<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\Concerns;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmOpportunity;
use App\Models\QuoteRequest;
use App\Services\Crm\Normalize;
use App\Services\Crm\Pipeline;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OpportunitiesController extends CrmController
{
    /** Câte carduri se afișează cel mult într-o coloană închisă (Finalizat, Pierdut). */
    private const CLOSED_LIMIT = 30;

    private function filtered(Request $request)
    {
        $q = CrmOpportunity::query()->visibleTo($request->user())->with(['company', 'contact', 'assignee']);
        if ($a = $request->query('assignee')) {
            $a === 'none' ? $q->whereNull('assignee_id') : $q->where('assignee_id', $a === 'me' ? $request->user()->id : (int) $a);
        }
        if ($p = $request->query('priority')) {
            $q->where('priority', $p);
        }
        if ($term = trim((string) $request->query('q'))) {
            $like = $this->like($term);
            $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhereHas('company', fn ($c) => $c->where('name', 'like', $like)));
        }

        return $q;
    }

    public function board(Request $request)
    {
        $columns = [];
        foreach (CrmOpportunity::STAGES as $key => $label) {
            $q = $this->filtered($request)->where('stage', $key);
            $closed = in_array($key, CrmOpportunity::CLOSED, true);
            $columns[$key] = [
                'label' => $label, 'total' => (clone $q)->count(),
                'items' => $closed ? $q->orderByDesc('stage_changed_at')->limit(self::CLOSED_LIMIT)->get() : $q->orderBy('sort')->orderBy('id')->get(),
            ];
        }

        return view('admin.crm.opportunities.board', ['columns' => $columns, 'users' => $this->staff()]);
    }

    public function index(Request $request)
    {
        $q = $this->filtered($request);
        if ($s = $request->query('stage')) {
            $s === 'open' ? $q->open() : $q->where('stage', $s);
        }

        return view('admin.crm.opportunities.index', ['items' => $q->latest()->paginate(30)->withQueryString(), 'users' => $this->staff()]);
    }

    public function create(Request $request)
    {
        return view('admin.crm.opportunities.create', [
            'companies' => CrmCompany::orderBy('name')->get(['id', 'name']),
            'contacts' => CrmContact::orderBy('name')->get(['id', 'name', 'company_id']),
            'users' => $this->staff(), 'companyId' => $request->integer('company') ?: null,
        ]);
    }

    public function store(Request $request)
    {
        $d = $this->data($request);
        $o = CrmOpportunity::create($d + [
            'stage' => CrmOpportunity::FIRST_STAGE, 'stage_changed_at' => now(),
            'sort' => (int) CrmOpportunity::where('stage', CrmOpportunity::FIRST_STAGE)->max('sort') + 1,
        ]);
        $o->log('sistem', 'Oportunitate introdusă manual.');
        AuditLog::record('crm.oportunitate.creata', $o, ['titlu' => $o->title]);
        if ($o->assignee_id && $o->assignee_id !== $request->user()->id) {
            CrmNotification::notify($o->assignee_id, 'alocare', 'Vi s-a alocat oportunitatea: '.$o->title, $o->crmUrl());
        }

        return redirect()->route('admin.crm.opportunities.show', $o)->with('status', 'Oportunitatea a fost adăugată.');
    }

    public function show(Request $request, CrmOpportunity $opportunity)
    {
        $this->authorizeRecord($request, $opportunity);
        $opportunity->load(['company', 'contact', 'lead', 'assignee', 'projects', 'activities.user', 'tasks.assignee', 'attachments.uploader']);
        $u = $request->user();
        // Cererea și fișierele tehnice se văd doar cu drepturile existente pe cereri.
        $quote = $opportunity->quote_request_id && $u->can_('quotes.view')
            ? QuoteRequest::whereKey($opportunity->quote_request_id)->visibleTo($u)->with('files')->first() : null;

        return view('admin.crm.opportunities.show', [
            'o' => $opportunity, 'quote' => $quote, 'users' => $this->staff(),
            'companies' => CrmCompany::orderBy('name')->get(['id', 'name']),
            'contacts' => CrmContact::orderBy('name')->get(['id', 'name', 'company_id']),
            'history' => $opportunity->activities->where('type', 'schimbare_etapa'),
        ]);
    }

    public function update(Request $request, CrmOpportunity $opportunity, Pipeline $pipeline)
    {
        $this->authorizeRecord($request, $opportunity);
        $d = $this->data($request);
        $assignee = $d['assignee_id'] ?? null;
        unset($d['assignee_id']);
        $opportunity->fill($d);
        $changed = array_keys($opportunity->getDirty());
        $values = array_values(array_intersect($changed, ['estimated_value', 'offered_value', 'accepted_value', 'currency']));
        $opportunity->save();
        if ($values) {
            $opportunity->log('sistem', 'Valori actualizate: estimată '.CrmOpportunity::money($opportunity->estimated_value, $opportunity->currency)
                .', ofertată '.CrmOpportunity::money($opportunity->offered_value, $opportunity->currency)
                .', acceptată '.CrmOpportunity::money($opportunity->accepted_value, $opportunity->currency).'.');
        }
        if ($changed) {
            AuditLog::record('crm.oportunitate.modificata', $opportunity, ['campuri' => $changed]);
        }
        $pipeline->assign($opportunity, $assignee ? (int) $assignee : null, $request->user());

        return back()->with('status', 'Oportunitatea a fost actualizată.');
    }

    /** Mutarea între etape: din kanban (fetch, JSON) sau din formularul cu listă de etape (fără JavaScript). */
    public function stage(Request $request, CrmOpportunity $opportunity, Pipeline $pipeline)
    {
        $this->authorizeRecord($request, $opportunity);
        $d = $request->validate([
            'stage' => ['required', Rule::in(array_keys(CrmOpportunity::STAGES))],
            'lost_reason' => 'nullable|string|max:255',
            'order' => 'nullable|array|max:500', 'order.*' => 'integer',
        ]);
        $moved = $pipeline->move($opportunity, $d['stage'], $request->user(), $d['lost_reason'] ?? null);
        if (! $moved && $d['stage'] === 'pierdut' && filled($d['lost_reason'] ?? null)) {
            $opportunity->update(['lost_reason' => $d['lost_reason']]);
        }
        // Ordinea cardurilor din coloana țintă, așa cum a rămas după mutare.
        foreach (array_values($d['order'] ?? []) as $i => $id) {
            CrmOpportunity::whereKey($id)->where('stage', $d['stage'])->update(['sort' => $i + 1]);
        }
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'moved' => $moved, 'stage' => $opportunity->stage, 'label' => $opportunity->stageLabel(),
                'counts' => CrmOpportunity::query()->visibleTo($request->user())->selectRaw('stage, count(*) as n')->groupBy('stage')->pluck('n', 'stage')]);
        }

        return back()->with('status', $moved ? 'Etapa a fost schimbată în „'.$opportunity->stageLabel().'”.' : 'Oportunitatea era deja în această etapă.');
    }

    public function destroy(Request $request, CrmOpportunity $opportunity)
    {
        $this->authorizeRecord($request, $opportunity);
        foreach ($opportunity->attachments as $a) {
            @unlink($a->absolutePath());
            $a->delete();
        }
        $opportunity->activities()->delete();
        $opportunity->tasks()->delete();
        AuditLog::record('crm.oportunitate.stearsa', $opportunity, ['titlu' => $opportunity->title]);
        $opportunity->delete();

        return redirect()->route('admin.crm.opportunities.index')->with('status', 'Oportunitatea a fost ștearsă.');
    }

    private function data(Request $request): array
    {
        $money = ['nullable', 'numeric', 'min:0', 'max:999999999999'];
        $d = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'nullable|integer|exists:crm_companies,id',
            'contact_id' => 'nullable|integer|exists:crm_contacts,id',
            'priority' => ['required', Rule::in(array_keys(Concerns::PRIORITIES))],
            'assignee_id' => $this->staffRule(),
            'due_date' => 'nullable|date',
            'service_key' => ['nullable', Rule::in(array_keys(QuoteRequest::PROCESSES))],
            'country' => 'nullable|alpha|size:2',
            'estimated_value' => $money, 'offered_value' => $money, 'accepted_value' => $money,
            'currency' => ['nullable', 'required_with:estimated_value,offered_value,accepted_value', Rule::in(Concerns::CURRENCIES)],
        ], ['currency.required_with' => 'Alegeți moneda pentru valorile introduse.']);
        $d['country'] = Normalize::country($d['country'] ?? null);
        foreach (['estimated_value', 'offered_value', 'accepted_value', 'currency', 'company_id', 'contact_id', 'due_date', 'service_key'] as $k) {
            $d[$k] = filled($d[$k] ?? null) ? $d[$k] : null;
        }

        return $d;
    }
}

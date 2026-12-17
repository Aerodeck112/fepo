<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmOpportunity;
use App\Services\Crm\LeadIntake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LeadsController extends CrmController
{
    /** Sursele propuse la introducerea manuală (se poate scrie și altceva în detalii). */
    public const MANUAL_SOURCES = ['telefon' => 'Telefon', 'email' => 'Email direct', 'targ' => 'Târg / expoziție', 'recomandare' => 'Recomandare', 'vizita' => 'Vizită', 'prospectare' => 'Prospectare', 'altul' => 'Altă sursă'];

    public function index(Request $request)
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);
        $q = CrmLead::query()->visibleTo($request->user())->with(['company', 'contact', 'quote'])->withCount('opportunities')->latest();
        foreach (['status', 'form_kind', 'source'] as $f) {
            if ($v = $request->query($f)) {
                $q->where($f, $v);
            }
        }
        if ($from = $request->query('from')) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $q->whereDate('created_at', '<=', $to);
        }
        if ($term = trim((string) $request->query('q'))) {
            $like = $this->like($term);
            $q->where(fn ($w) => $w->whereHas('company', fn ($c) => $c->where('name', 'like', $like))
                ->orWhereHas('contact', fn ($c) => $c->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orWhere('utm_campaign', 'like', $like));
        }

        return view('admin.crm.leads.index', [
            'items' => $q->paginate(30)->withQueryString(),
            'sources' => CrmLead::query()->distinct()->orderBy('source')->limit(100)->pluck('source'),
        ]);
    }

    public function create()
    {
        return view('admin.crm.leads.create', ['companies' => CrmCompany::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request, LeadIntake $intake)
    {
        $d = $request->validate([
            'company_id' => 'nullable|integer|exists:crm_companies,id',
            'company_name' => 'nullable|string|max:255',
            'vat' => 'nullable|string|max:30',
            'website' => 'nullable|string|max:190',
            'country' => 'nullable|alpha|size:2',
            'contact_name' => 'required|string|max:255',
            'position' => 'nullable|string|max:120',
            'email' => 'nullable|email:rfc|max:190',
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'source' => ['required', Rule::in(array_keys(self::MANUAL_SOURCES))],
            'source_detail' => 'nullable|string|max:120',
            'note' => 'nullable|string|max:4000',
        ], ['phone.regex' => 'Numărul de telefon poate conține doar cifre, spații și + ( ) - . /']);
        $lead = DB::transaction(function () use ($d, $intake, $request) {
            $company = ! empty($d['company_id']) ? CrmCompany::find($d['company_id']) : $intake->resolveCompany([
                'name' => $d['company_name'] ?? null, 'vat' => $d['vat'] ?? null, 'website' => $d['website'] ?? null,
                'email' => $d['email'] ?? null, 'country' => $d['country'] ?? null, 'owner_id' => $request->user()->id,
            ]);
            $contact = $intake->resolveContact(['name' => $d['contact_name'], 'email' => $d['email'] ?? null, 'phone' => $d['phone'] ?? null, 'position' => $d['position'] ?? null], $company);
            $lead = CrmLead::create([
                'source' => $d['source'], 'source_detail' => $d['source_detail'] ?? null, 'form_kind' => 'manual', 'status' => 'nou',
                'company_id' => $company?->id ?? $contact->company_id, 'contact_id' => $contact->id, 'locale' => 'ro',
            ]);
            $lead->log('sistem', 'Lead introdus manual.');
            if (filled($d['note'] ?? null)) {
                $lead->log('nota', $d['note']);
            }

            return $lead;
        });
        AuditLog::record('crm.lead.creat', $lead, ['sursa' => $lead->source]);

        return redirect()->route('admin.crm.leads.show', $lead)->with('status', 'Lead-ul a fost adăugat.');
    }

    public function show(Request $request, CrmLead $lead)
    {
        $this->authorizeRecord($request, $lead);

        return view('admin.crm.leads.show', [
            'lead' => $lead->load(['company', 'contact', 'quote', 'opportunities.assignee', 'activities.user', 'tasks.assignee', 'attachments.uploader']),
            'users' => $this->staff(),
        ]);
    }

    public function status(Request $request, CrmLead $lead)
    {
        $this->authorizeRecord($request, $lead);
        $d = $request->validate(['status' => ['required', Rule::in(['nou', 'calificat', 'descalificat'])], 'reason' => 'nullable|string|max:500']);
        if ($lead->status === 'convertit') {
            return back()->with('warning', 'Lead-ul este deja convertit în oportunitate.');
        }
        if ($lead->status !== $d['status']) {
            $from = $lead->statusLabel();
            $lead->update(['status' => $d['status']]);
            $lead->log('sistem', 'Stare: '.$from.' → '.$lead->statusLabel().(filled($d['reason'] ?? null) ? ' ('.$d['reason'].')' : ''));
            AuditLog::record('crm.lead.stare', $lead, ['stare' => $d['status']]);
        }

        return back()->with('status', 'Starea lead-ului a fost actualizată.');
    }

    public function convert(Request $request, CrmLead $lead)
    {
        $this->authorizeRecord($request, $lead);
        $d = $request->validate(['title' => 'nullable|string|max:255', 'assignee_id' => $this->staffRule()]);
        if ($existing = $lead->opportunities()->first()) {
            return redirect()->route('admin.crm.opportunities.show', $existing)->with('warning', 'Lead-ul are deja o oportunitate.');
        }
        $o = DB::transaction(function () use ($lead, $d, $request) {
            $o = CrmOpportunity::create([
                'title' => filled($d['title'] ?? null) ? $d['title'] : mb_substr(($lead->company?->name ?? $lead->contact?->name ?? 'Lead #'.$lead->id), 0, 255),
                'company_id' => $lead->company_id, 'contact_id' => $lead->contact_id, 'lead_id' => $lead->id, 'quote_request_id' => $lead->quote_request_id,
                'stage' => CrmOpportunity::FIRST_STAGE, 'priority' => 'normala', 'assignee_id' => $d['assignee_id'] ?? $request->user()->id,
                'country' => $lead->company?->country, 'service_key' => $lead->quote?->process,
                'stage_changed_at' => now(), 'sort' => (int) CrmOpportunity::where('stage', CrmOpportunity::FIRST_STAGE)->max('sort') + 1,
            ]);
            $lead->update(['status' => 'convertit']);
            $lead->log('sistem', 'Convertit în oportunitatea #'.$o->id.'.');
            $o->log('sistem', 'Oportunitate creată din lead-ul #'.$lead->id.'.');

            return $o;
        });
        AuditLog::record('crm.lead.convertit', $lead, ['oportunitate' => $o->id]);
        if ($o->assignee_id && $o->assignee_id !== $request->user()->id) {
            CrmNotification::notify($o->assignee_id, 'alocare', 'Vi s-a alocat oportunitatea: '.$o->title, $o->crmUrl());
        }

        return redirect()->route('admin.crm.opportunities.show', $o)->with('status', 'Lead-ul a fost convertit în oportunitate.');
    }

    public function destroy(Request $request, CrmLead $lead)
    {
        $this->authorizeRecord($request, $lead);
        foreach ($lead->attachments as $a) {
            @unlink($a->absolutePath());
            $a->delete();
        }
        $lead->activities()->delete();
        $lead->tasks()->delete();
        AuditLog::record('crm.lead.sters', $lead);
        $lead->delete();

        return redirect()->route('admin.crm.leads.index')->with('status', 'Lead-ul a fost șters.');
    }
}

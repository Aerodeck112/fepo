<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CampaignMessage;
use App\Models\ContactRule;
use App\Models\Prospect;
use App\Models\ProspectContact;
use App\Models\ProspectEvent;
use App\Models\ProspectSearch;
use App\Models\Suppression;
use App\Models\User;
use App\Services\Prospecting\Engine;
use App\Services\Prospecting\Providers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProspectingController extends Controller
{
    public function searches()
    {
        return view('admin.prospecting.searches', ['items' => ProspectSearch::latest()->paginate(30)]);
    }

    public function storeSearch(Request $request)
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'countries' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z]{2}(\s*,\s*[A-Za-z]{2})*$/'],
            'industries' => ['array'], 'industries.*' => [Rule::in(array_keys(config('fepo.prospecting.industries')))],
            'processes' => ['array'], 'processes.*' => [Rule::in(array_keys(config('fepo.prospecting.process_hints')))],
            'profile' => ['nullable', 'string', 'max:1000'],
            'provider' => ['required', Rule::in(array_keys(Providers::LABELS))],
            'seed_urls' => ['nullable', 'required_if:provider,urls', 'string', 'max:20000'],
            'max_results' => ['required', 'integer', 'min:1', 'max:200'],
        ]);
        if (! Providers::configured($d['provider'])) {
            return back()->withErrors(['provider' => 'Sursa aleasă nu este configurată (cheia lipsește). Integrarea rămâne explicit neconfigurată.'])->withInput();
        }
        $d['countries'] = array_values(array_unique(array_map(fn ($c) => strtoupper(trim($c)), explode(',', $d['countries']))));
        $s = ProspectSearch::create($d + ['created_by' => $request->user()->id]);
        AuditLog::record('prospectare.cautare', $s, ['tari' => $d['countries'], 'sursa' => $d['provider']]);

        return back()->with('status', 'Căutarea a fost pusă în coadă. Rulează în loturi scurte prin cron; o puteți porni și manual.');
    }

    public function runSearch(ProspectSearch $search, Engine $engine)
    {
        if (in_array($search->status, ['in_asteptare', 'ruleaza'], true)) {
            $n = $engine->step($search, (int) config('fepo.prospecting.batch_sites'));
            $search->refresh();

            return back()->with('status', "Au fost analizate $n site-uri. Progres: {$search->processed}, firme cu dovezi: {$search->found}.".($search->last_error ? ' Ultima eroare: '.$search->last_error : ''));
        }

        return back()->with('status', 'Căutarea nu mai rulează.');
    }

    public function stopSearch(ProspectSearch $search)
    {
        $search->update(['status' => 'oprita']);

        return back()->with('status', 'Căutarea a fost oprită.');
    }

    public function index(Request $request)
    {
        $q = Prospect::query()->withCount(['evidence', 'contacts'])->orderByDesc('score')->orderByDesc('id');
        foreach (['status', 'country', 'industry'] as $f) {
            if ($v = $request->query($f)) {
                $q->where($f, $v);
            }
        }
        if ($sid = (int) $request->query('search')) {
            $q->where('search_id', $sid);
        }
        if ($min = (int) $request->query('min')) {
            $q->where('score', '>=', $min);
        }
        if ($request->query('activ')) {
            $q->whereHas('evidence', fn ($e) => $e->where('kind', 'cerere_activa'));
        }
        if ($term = trim((string) $request->query('q'))) {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('domain', 'like', $like));
        }

        return view('admin.prospecting.index', ['items' => $q->paginate(40)->withQueryString(), 'campaigns' => \App\Models\Campaign::whereIn('status', ['ciorna', 'aprobata'])->get()]);
    }

    public function show(Prospect $prospect)
    {
        return view('admin.prospecting.show', [
            'p' => $prospect->load(['evidence', 'contacts', 'events.user', 'owner', 'search', 'messages.campaign']),
            'users' => User::where('is_active', true)->whereIn('role', ['admin', 'sales'])->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Prospect $prospect)
    {
        $d = $request->validate([
            'status' => ['required', Rule::in(array_keys(Prospect::STATUSES))],
            'owner_id' => ['nullable', Rule::exists('users', 'id')->where('is_active', true)],
            'next_action' => ['nullable', 'string', 'max:255'],
            'next_action_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:3000'],
        ]);
        $note = $d['note'] ?? null;
        unset($d['note']);
        $prospect->update($d);
        ProspectEvent::create(['prospect_id' => $prospect->id, 'user_id' => $request->user()->id, 'type' => 'modificare',
            'body' => 'Stare: '.$prospect->statusLabel().'; responsabil: '.($prospect->owner?->name ?? '—').'; următoarea acțiune: '.($d['next_action'] ?? '—').($note ? "\n".$note : '')]);
        if ($prospect->status === 'exclus') {
            CampaignMessage::where('prospect_id', $prospect->id)->whereIn('status', ['ciorna', 'aprobat', 'programat'])->update(['status' => 'exclus', 'processed_at' => now(), 'result' => 'firma a fost exclusă de operator']);
        }
        AuditLog::record('prospect.modificat', $prospect, ['stare' => $prospect->status]);

        return back()->with('status', 'Fișa firmei a fost actualizată.');
    }

    /** Opoziție sau bounce pe o adresă: intră imediat pe lista de excludere și iese din orice coadă. */
    public function contactFlag(Request $request, ProspectContact $contact)
    {
        $d = $request->validate(['reason' => ['required', Rule::in(['opozitie', 'bounce'])]]);
        if ($contact->email) {
            Suppression::firstOrCreate(['email' => $contact->email], ['reason' => $d['reason'], 'created_by' => $request->user()->id, 'note' => 'Marcat din fișa firmei']);
            CampaignMessage::where('contact_id', $contact->id)->whereIn('status', ['ciorna', 'aprobat', 'programat'])
                ->update(['status' => 'exclus', 'processed_at' => now(), 'result' => Suppression::REASONS[$d['reason']]]);
        }
        if ($d['reason'] === 'bounce') {
            $contact->update(['verification' => 'bounce']);
        }
        ProspectEvent::create(['prospect_id' => $contact->prospect_id, 'user_id' => $request->user()->id, 'type' => $d['reason'], 'body' => Suppression::REASONS[$d['reason']].': '.($contact->email ?? $contact->url)]);
        AuditLog::record('prospect.contact_exclus', $contact, ['motiv' => $d['reason']]);

        return back()->with('status', 'Adresa a fost trecută pe lista de excludere.');
    }

    public function suppressions()
    {
        return view('admin.prospecting.suppressions', ['items' => Suppression::latest()->paginate(50)]);
    }

    public function storeSuppression(Request $request)
    {
        $d = $request->validate([
            'value' => ['required', 'string', 'max:190'],
            'reason' => ['required', Rule::in(array_keys(Suppression::REASONS))],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        $v = strtolower(trim($d['value']));
        $isEmail = str_contains($v, '@');
        if ($isEmail ? ! filter_var($v, FILTER_VALIDATE_EMAIL) : ! preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/', $v)) {
            return back()->withErrors(['value' => 'Introduceți o adresă de email sau un domeniu (firma.de).'])->withInput();
        }
        Suppression::firstOrCreate([$isEmail ? 'email' : 'domain' => $v], ['reason' => $d['reason'], 'note' => $d['note'] ?? null, 'created_by' => $request->user()->id]);
        $match = $isEmail ? fn ($q) => $q->where('email', $v) : fn ($q) => $q->where('email', 'like', '%@'.$v);
        $n = CampaignMessage::whereIn('status', ['ciorna', 'aprobat', 'programat'])->whereHas('contact', $match)
            ->update(['status' => 'exclus', 'processed_at' => now(), 'result' => 'pe lista de excludere ('.Suppression::REASONS[$d['reason']].')']);
        AuditLog::record('excludere.adaugata', null, ['valoare' => $v, 'motiv' => $d['reason']]);

        return back()->with('status', 'Adăugat pe lista de excludere'.($n ? "; $n mesaje programate au fost scoase din coadă" : '').'.');
    }

    public function rules()
    {
        return view('admin.prospecting.rules', ['items' => ContactRule::with('reviewer')->orderBy('country')->orderBy('recipient_type')->get()]);
    }

    /** Regulile de contact se documentează și se revizuiesc de administrator înainte de activare. */
    public function storeRule(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Regulile de contact le revizuiește administratorul.');
        $d = $request->validate([
            'country' => ['required', 'string', 'size:2', 'alpha'],
            'recipient_type' => ['required', Rule::in(array_keys(ContactRule::TYPES))],
            'allowed' => ['nullable', 'boolean'],
            'basis' => ['required', 'string', 'min:20', 'max:3000'],
            'min_days_between' => ['required', 'integer', 'min:1', 'max:3650'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $rule = ContactRule::updateOrCreate(['country' => strtoupper($d['country']), 'recipient_type' => $d['recipient_type']], [
            'allowed' => $request->boolean('allowed'), 'basis' => $d['basis'], 'min_days_between' => $d['min_days_between'],
            'is_active' => $request->boolean('is_active'), 'reviewed_by' => $request->user()->id, 'reviewed_at' => now(),
        ]);
        AuditLog::record('prospectare.regula', $rule, ['tara' => $rule->country, 'tip' => $rule->recipient_type, 'permis' => $rule->allowed, 'activa' => $rule->is_active]);

        return back()->with('status', 'Regula pentru '.$rule->country.' / '.ContactRule::TYPES[$rule->recipient_type].' a fost salvată și marcată ca revizuită.');
    }
}

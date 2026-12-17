<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Prospect;
use App\Services\Prospecting\Outreach;
use App\Services\Prospecting\Writer;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampaignsController extends Controller
{
    public function index()
    {
        return view('admin.campaigns.index', ['items' => Campaign::withCount(['messages', 'messages as sent_count' => fn ($q) => $q->whereIn('status', ['trimis', 'simulat'])])->latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'country' => ['required', 'string', 'size:2', 'alpha'],
            'language' => ['required', Rule::in(array_keys(Locales::all()))],
            'process' => ['nullable', Rule::in(array_keys(config('fepo.prospecting.process_hints')))],
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_email' => ['required', 'email', 'max:190'],
            'daily_cap' => ['required', 'integer', 'min:1', 'max:500'],
        ]);
        $d['country'] = strtoupper($d['country']);
        $c = Campaign::create($d + ['created_by' => $request->user()->id]);
        AuditLog::record('campanie.creata', $c);

        return redirect()->route('admin.campaigns.show', $c)->with('status', 'Campania a fost creată ca ciornă.');
    }

    public function show(Campaign $campaign)
    {
        return view('admin.campaigns.show', ['c' => $campaign, 'messages' => $campaign->messages()->with(['prospect', 'contact', 'evidence'])->orderBy('id')->get(), 'realSending' => Outreach::realSending()]);
    }

    /** Adaugă firme: pentru fiecare se alege cea mai bună adresă publicată și se redactează propunerea. */
    public function addProspects(Request $request, Campaign $campaign, Writer $writer)
    {
        abort_if(in_array($campaign->status, ['oprita', 'incheiata'], true), 422);
        $ids = $request->validate(['prospects' => ['required', 'array', 'max:200'], 'prospects.*' => ['integer']])['prospects'];
        $made = 0;
        $skipped = [];
        foreach (Prospect::whereIn('id', $ids)->with('contacts')->get() as $p) {
            $contact = $p->contacts->where('channel', 'email')->where('verification', '!=', 'bounce')
                ->sortBy(fn ($c) => ['departament' => 0, 'general' => 1, 'persoana' => 2][$c->contact_type] ?? 3)->first();
            if (! $contact) {
                $skipped[] = $p->name.' (doar formular sau portal: contact manual pe canalul firmei)';

                continue;
            }
            if (CampaignMessage::where('campaign_id', $campaign->id)->where('contact_id', $contact->id)->exists()) {
                continue;
            }
            $draft = $writer->draft($p, $contact, $campaign);
            if (! $draft) {
                $skipped[] = $p->name.' (nicio dovadă legată de o capabilitate publicată)';

                continue;
            }
            CampaignMessage::create($draft + ['campaign_id' => $campaign->id, 'prospect_id' => $p->id, 'contact_id' => $contact->id]);
            $made++;
        }
        AuditLog::record('campanie.mesaje_redactate', $campaign, ['mesaje' => $made]);

        return redirect()->route('admin.campaigns.show', $campaign)->with('status', "Au fost redactate $made propuneri.".($skipped ? ' Fără mesaj: '.implode('; ', $skipped).'.' : ''));
    }

    public function updateMessage(Request $request, Campaign $campaign, CampaignMessage $message)
    {
        abort_unless($message->campaign_id === $campaign->id, 404);
        abort_unless(in_array($message->status, ['ciorna', 'aprobat'], true), 422, 'Mesajul nu se mai poate modifica.');
        $d = $request->validate(['subject' => ['required', 'string', 'max:190'], 'body' => ['required', 'string', 'max:8000']]);
        if (! str_contains($d['body'], ':optout')) {
            return back()->withErrors(['body' => 'Textul trebuie să păstreze :optout (linkul de dezabonare).'])->withInput();
        }
        $message->update($d + ['status' => 'ciorna', 'approved_by' => null, 'approved_at' => null]);

        return back()->with('status', 'Mesajul a fost salvat; aprobați-l din nou înainte de programare.');
    }

    public function approveMessage(Request $request, Campaign $campaign, CampaignMessage $message)
    {
        abort_unless($message->campaign_id === $campaign->id && $message->status === 'ciorna', 422);
        $message->update(['status' => 'aprobat', 'approved_by' => $request->user()->id, 'approved_at' => now()]);
        AuditLog::record('campanie.mesaj_aprobat', $message);

        return back()->with('status', 'Mesajul a fost aprobat.');
    }

    public function schedule(Request $request, Campaign $campaign)
    {
        $d = $request->validate(['at' => ['required', 'date', 'after_or_equal:'.now()->subMinutes(5)->toDateTimeString()]]);
        $n = $campaign->messages()->where('status', 'aprobat')->update(['status' => 'programat', 'scheduled_at' => $d['at']]);
        AuditLog::record('campanie.programata', $campaign, ['mesaje' => $n, 'la' => $d['at']]);

        return back()->with('status', "$n mesaje aprobate au fost programate. Eligibilitatea se verifică din nou chiar înainte de fiecare trimitere.");
    }

    public function approve(Request $request, Campaign $campaign)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Campaniile le aprobă administratorul.');
        $campaign->update(['status' => 'aprobata', 'approved_by' => $request->user()->id, 'approved_at' => now()]);
        AuditLog::record('campanie.aprobata', $campaign);

        return back()->with('status', 'Campania este aprobată. Mesajele programate pleacă la ora lor'.(Outreach::realSending() ? '.' : ' (în simulare: trimiterea reală este dezactivată).'));
    }

    public function stop(Campaign $campaign)
    {
        $campaign->update(['status' => 'oprita']);
        $campaign->messages()->where('status', 'programat')->update(['status' => 'aprobat', 'scheduled_at' => null]);
        AuditLog::record('campanie.oprita', $campaign);

        return back()->with('status', 'Campania a fost oprită; mesajele programate au revenit la „aprobat”.');
    }

    public function run(Outreach $outreach)
    {
        $n = $outreach->process(50);

        return back()->with('status', "Procesare: {$n['trimis']} trimise, {$n['simulat']} simulate, {$n['exclus']} excluse la verificare.");
    }
}

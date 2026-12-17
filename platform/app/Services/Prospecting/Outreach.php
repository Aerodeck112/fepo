<?php

namespace App\Services\Prospecting;

use App\Models\AuditLog;
use App\Models\CampaignMessage;
use App\Models\ContactRule;
use App\Models\MailOutbox;
use App\Models\ProspectEvent;
use App\Models\Suppression;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

/**
 * Trimiterea mesajelor programate. Eligibilitatea se verifică din nou chiar înainte de fiecare
 * trimitere: lista de excludere, regula de contact a țării, plafonul de frecvență, starea
 * campaniei. Fără trimitere reală activată (implicit, și oricând pe staging) rezultatul e o simulare.
 */
class Outreach
{
    public const DEFER = 'amanat';

    public static function realSending(): bool
    {
        return (bool) config('fepo.prospecting.real_sending') && app()->environment('production') && (bool) setting('prospecting.real_sending_enabled');
    }

    /** null = eligibil; self::DEFER = mai târziu; altfel motivul excluderii. */
    public function check(CampaignMessage $m): ?string
    {
        $c = $m->campaign;
        $contact = $m->contact;
        if ($c->status !== 'aprobata') {
            return self::DEFER;
        }
        if (! $m->approved_by) {
            return 'mesajul nu este aprobat de operator';
        }
        if ($contact->channel !== 'email' || ! $contact->email) {
            return 'contactul nu are adresă de email: se folosește formularul sau portalul firmei, manual';
        }
        if ($s = Suppression::blocks($contact->email)) {
            return 'adresa sau domeniul este pe lista de excludere ('.(Suppression::REASONS[$s->reason] ?? $s->reason).')';
        }
        if ($contact->verification === 'bounce') {
            return 'adresa a returnat eroare de livrare (bounce)';
        }
        if (in_array($m->prospect->status, ['exclus', 'client'], true)) {
            return 'firma este marcată „'.$m->prospect->statusLabel().'”';
        }
        $rule = ContactRule::where('country', $c->country)->where('recipient_type', $contact->contact_type)->first();
        if (! $rule || ! $rule->is_active || ! $rule->reviewed_at) {
            return 'nu există o regulă de contact activă și revizuită pentru '.$c->country.' / '.(ContactRule::TYPES[$contact->contact_type] ?? $contact->contact_type);
        }
        if (! $rule->allowed) {
            return 'regula de contact pentru '.$c->country.' nu permite acest tip de destinatar';
        }
        $domain = substr(strrchr($contact->email, '@'), 1);
        $recent = CampaignMessage::where('id', '!=', $m->id)->whereIn('status', ['trimis', 'simulat'])
            ->where('processed_at', '>=', now()->subDays($rule->min_days_between))
            ->whereHas('contact', fn ($q) => $q->where('email', 'like', '%@'.$domain))->exists();
        if ($recent) {
            return 'plafon de frecvență: domeniul a primit un mesaj în ultimele '.$rule->min_days_between.' zile';
        }
        $today = CampaignMessage::where('campaign_id', $c->id)->whereIn('status', ['trimis', 'simulat'])->where('processed_at', '>=', now()->startOfDay())->count();
        if ($today >= $c->daily_cap) {
            return self::DEFER;
        }

        return null;
    }

    public function process(int $limit = 20): array
    {
        $lock = Cache::lock('outreach', 120);
        if (! $lock->get()) {
            return ['trimis' => 0, 'simulat' => 0, 'exclus' => 0];
        }
        $n = ['trimis' => 0, 'simulat' => 0, 'exclus' => 0];
        try {
            $due = CampaignMessage::where('status', 'programat')->where('scheduled_at', '<=', now())->orderBy('scheduled_at')->limit($limit)->pluck('id');
            foreach ($due as $id) {
                $r = $this->dispatch($id);
                if ($r) {
                    $n[$r]++;
                }
            }
        } finally {
            $lock->release();
        }

        return $n;
    }

    /** Un singur mesaj; întoarce starea finală sau null dacă a fost amânat. */
    public function dispatch(int $id): ?string
    {
        return DB::transaction(function () use ($id) {
            $m = CampaignMessage::with(['campaign', 'contact', 'prospect'])->lockForUpdate()->find($id);
            if (! $m || $m->status !== 'programat') {
                return null;
            }
            $reason = $this->check($m);
            if ($reason === self::DEFER) {
                return null;
            }
            if ($reason !== null) {
                $m->update(['status' => 'exclus', 'processed_at' => now(), 'result' => mb_substr($reason, 0, 255)]);
                $this->event($m, 'Mesaj exclus la verificarea dinaintea trimiterii: '.$reason.'.');

                return 'exclus';
            }
            if (self::realSending()) {
                MailOutbox::create([
                    'template' => 'outreach', 'to_email' => $m->contact->email, 'subject' => $m->subject,
                    'payload' => ['message_id' => $m->id, 'reply_to' => $m->campaign->sender_email, 'reply_name' => $m->campaign->sender_name],
                    'related_type' => 'campaign_message', 'related_id' => $m->id, 'dedupe_key' => 'outreach:'.$m->id, 'next_attempt_at' => now(),
                ]);
                $m->update(['status' => 'trimis', 'processed_at' => now(), 'result' => 'pus în coada de trimitere']);
                $m->prospect->update(['status' => 'contactat']);
                $this->event($m, 'Mesaj trimis la '.$m->contact->email.' (campania „'.$m->campaign->name.'”).');
                AuditLog::record('campanie.mesaj_trimis', $m, ['catre' => $m->contact->email], $m->approved_by);

                return 'trimis';
            }
            $m->update(['status' => 'simulat', 'processed_at' => now(), 'result' => 'Simulare: toate verificările au trecut; mesajul ar fi plecat la '.$m->contact->email.'. Trimiterea reală este dezactivată.']);
            $this->event($m, 'Simulare: mesajul către '.$m->contact->email.' ar fi fost trimis.');

            return 'simulat';
        });
    }

    public static function optOutUrl(CampaignMessage $m): string
    {
        return URL::signedRoute('outreach.optout', ['message' => $m->id]);
    }

    /** Corpul final al mesajului, cu linkul de dezabonare. */
    public static function render(CampaignMessage $m): string
    {
        return str_replace(':optout', self::optOutUrl($m), $m->body);
    }

    private function event(CampaignMessage $m, string $body): void
    {
        ProspectEvent::create(['prospect_id' => $m->prospect_id, 'type' => 'campanie', 'body' => $body]);
    }
}

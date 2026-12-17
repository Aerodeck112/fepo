<?php

namespace App\Services\Offers;

use App\Models\AuditLog;
use App\Models\MailOutbox;
use App\Models\Offer;
use App\Models\QuoteEvent;
use App\Models\QuoteRequest;
use App\Models\RateCard;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Fluxul ofertei: revizii, ipoteze, aprobare tehnică (inginer) și comercială (vânzări), PDF și
 * trimitere. O revizie trimisă nu se mai modifică; o schimbare înseamnă revizia următoare,
 * iar cele vechi rămân în istoric.
 */
class OfferService
{
    public function __construct(private Calculator $calc, private OfferPdf $pdf) {}

    public function newRevision(QuoteRequest $quote, User $user): Offer
    {
        return DB::transaction(function () use ($quote, $user) {
            QuoteRequest::whereKey($quote->id)->lockForUpdate()->first();
            $prev = Offer::where('quote_request_id', $quote->id)->orderByDesc('revision')->first();
            if ($prev && $prev->status === 'ciorna') {
                throw new RuntimeException('Revizia '.$prev->revision.' este încă ciornă: lucrați pe ea.');
            }
            $card = RateCard::current();
            $offer = Offer::create([
                'quote_request_id' => $quote->id,
                'revision' => ($prev->revision ?? 0) + 1,
                'status' => 'ciorna',
                'issuer_company_id' => $prev->issuer_company_id ?? $quote->company_id,
                'rate_card_id' => $card?->id,
                'currency' => $prev->currency ?? 'EUR',
                'locale' => $quote->locale ?: 'ro',
                'inputs' => $prev->inputs ?? $this->prefill($quote),
                'validity_days' => $prev->validity_days ?? 30,
                'lead_time' => $prev->lead_time ?? null,
                'payment_terms' => $prev->payment_terms ?? null,
                'incoterm' => $prev->incoterm ?? null,
                'client_notes' => $prev->client_notes ?? null,
                'created_by' => $user->id,
            ]);
            $this->recalculate($offer);
            $this->event($quote, $user, 'oferta', 'Revizia '.$offer->revision.' a ofertei a fost creată'.($prev ? ' pornind de la revizia '.$prev->revision : '').'.');
            AuditLog::record('oferta.creata', $offer, ['revizie' => $offer->revision]);

            return $offer;
        });
    }

    /** Ce se poate prelua sigur din cerere; restul îl completează inginerul. */
    private function prefill(QuoteRequest $q): array
    {
        $proc = match ($q->process) {
            'stantare_progresiva', 'productie_piese' => 'stantare',
            'prelucrari_cnc' => 'cnc',
            'electroeroziune' => 'edm',
            'zincare_electrolitica' => 'zincare',
            default => '',
        };
        $tiers = array_filter(array_map(fn ($v) => (int) preg_replace('/\D/', '', (string) $v), [$q->lot_size, $q->annual_volume]));

        return [
            'process' => $proc,
            'zinc' => $q->finish === 'zincare_electrolitica' && $proc !== 'zincare',
            'transport_country' => $q->delivery_country,
            'tool_mode' => 'separat',
            'tiers' => implode(', ', array_unique($tiers)),
            'scrap_percent' => 3,
        ];
    }

    public function update(Offer $offer, array $data, User $user): Offer
    {
        if (! $offer->isEditable()) {
            throw new RuntimeException('Doar o revizie în ciornă se poate modifica.');
        }
        $before = $offer->inputs_hash;
        $offer->fill($data);
        $this->recalculate($offer);
        if ($before !== $offer->inputs_hash && ($offer->engineer_approved_at || $offer->sales_approved_at)) {
            $offer->forceFill(['engineer_approved_by' => null, 'engineer_approved_at' => null, 'sales_approved_by' => null, 'sales_approved_at' => null])->save();
            $this->event($offer->quote, $user, 'oferta', 'Ipotezele reviziei '.$offer->revision.' s-au schimbat: aprobările au fost anulate.');
        }
        AuditLog::record('oferta.modificata', $offer, ['revizie' => $offer->revision]);

        return $offer;
    }

    public function recalculate(Offer $offer): void
    {
        $card = $offer->rateCard;
        $offer->result = $card
            ? $this->calc->calculate($offer->inputs ?? [], $card, $offer->currency)
            : ['ok' => false, 'missing' => Calculator::missing($offer->inputs ?? []), 'errors' => ['Nu există o versiune de tarife aprobată.']];
        $offer->inputs_hash = $offer->computeHash();
        $offer->save();
    }

    public function approveTechnical(Offer $offer, User $user): void
    {
        $this->assertDraftReady($offer);
        if (! $user->can_('offers.approve_tech')) {
            throw new RuntimeException('Aprobarea tehnică o dă inginerul.');
        }
        $offer->forceFill(['engineer_approved_by' => $user->id, 'engineer_approved_at' => now()])->save();
        $this->event($offer->quote, $user, 'oferta', 'Revizia '.$offer->revision.': ipotezele tehnice au fost validate.');
        AuditLog::record('oferta.aprobare_tehnica', $offer, ['revizie' => $offer->revision, 'hash' => $offer->inputs_hash]);
    }

    /** Aprobarea comercială închide revizia și generează PDF-ul final. */
    public function approveCommercial(Offer $offer, User $user): void
    {
        $this->assertDraftReady($offer);
        if (! $user->can_('offers.approve_sales')) {
            throw new RuntimeException('Aprobarea comercială o dă responsabilul de vânzări.');
        }
        if (! $offer->engineer_approved_at) {
            throw new RuntimeException('Mai întâi inginerul validează ipotezele tehnice.');
        }
        if (empty($offer->lead_time)) {
            throw new RuntimeException('Completați termenul de livrare aprobat.');
        }
        $offer->forceFill(['sales_approved_by' => $user->id, 'sales_approved_at' => now(), 'status' => 'aprobata'])->save();
        $this->pdf->store($offer);
        $this->event($offer->quote, $user, 'oferta', 'Revizia '.$offer->revision.' a fost aprobată comercial; PDF-ul final a fost generat.');
        AuditLog::record('oferta.aprobare_comerciala', $offer, ['revizie' => $offer->revision, 'pdf_sha256' => $offer->pdf_sha256]);
    }

    /** O revizie aprobată, dar netrimisă, se poate redeschide pentru corecturi. */
    public function reopen(Offer $offer, User $user): void
    {
        if ($offer->status !== 'aprobata') {
            throw new RuntimeException('Doar o revizie aprobată și netrimisă se poate redeschide.');
        }
        if ($offer->pdf_path) {
            @unlink(storage_path('app/private/'.$offer->pdf_path));
        }
        $offer->forceFill(['status' => 'ciorna', 'engineer_approved_by' => null, 'engineer_approved_at' => null, 'sales_approved_by' => null, 'sales_approved_at' => null, 'pdf_path' => null, 'pdf_sha256' => null])->save();
        $this->event($offer->quote, $user, 'oferta', 'Revizia '.$offer->revision.' a fost redeschisă; aprobările au fost anulate.');
        AuditLog::record('oferta.redeschisa', $offer);
    }

    /**
     * Trimite oferta clientului. Idempotent: a doua apelare (dublu click, job reluat) nu mai
     * creează niciun email. Cheia unică din outbox garantează asta și la concurență.
     */
    public function send(Offer $offer, User $user): bool
    {
        if (! $user->can_('offers.send')) {
            throw new RuntimeException('Trimiterea o face responsabilul de vânzări.');
        }

        return DB::transaction(function () use ($offer, $user) {
            $o = Offer::whereKey($offer->id)->lockForUpdate()->first();
            if ($o->status === 'trimisa') {
                return false;
            }
            if ($o->status !== 'aprobata' || ! $o->pdf_path) {
                throw new RuntimeException('Oferta trebuie aprobată tehnic și comercial înainte de trimitere.');
            }
            $q = $o->quote;
            $key = 'offer:'.$o->id;
            if (MailOutbox::where('dedupe_key', $key)->exists()) {
                return false;
            }
            MailOutbox::create([
                'template' => 'client_offer', 'to_email' => $q->email, 'to_name' => $q->name,
                'subject' => __('Oferta :number', ['number' => $o->number()], $o->locale),
                'payload' => ['quote_id' => $q->id, 'offer_id' => $o->id, 'attach' => $o->pdf_path, 'attach_name' => $o->number().'.pdf'],
                'related_type' => 'quote', 'related_id' => $q->id, 'dedupe_key' => $key, 'next_attempt_at' => now(),
            ]);
            Offer::where('quote_request_id', $q->id)->where('status', 'trimisa')->update(['status' => 'inlocuita']);
            $o->forceFill(['status' => 'trimisa', 'sent_at' => now(), 'sent_by' => $user->id, 'sent_to' => $q->email])->save();
            $q->update(['status' => 'oferta_trimisa']);
            $this->event($q, $user, 'oferta', 'Revizia '.$o->revision.' a fost trimisă la '.$q->email.'.');
            AuditLog::record('oferta.trimisa', $o, ['revizie' => $o->revision, 'catre' => $q->email]);

            return true;
        });
    }

    /** Cerere de clarificare către client, în limba lui. */
    public function requestClarification(QuoteRequest $q, array $questionKeys, ?string $freeText, User $user): void
    {
        $questionKeys = array_values(array_intersect($questionKeys, array_keys(Clarifications::QUESTIONS)));
        $freeText = trim((string) $freeText);
        if (! $questionKeys && $freeText === '') {
            throw new RuntimeException('Alegeți cel puțin o întrebare sau scrieți una.');
        }
        DB::transaction(function () use ($q, $questionKeys, $freeText, $user) {
            $n = QuoteEvent::where('quote_request_id', $q->id)->where('type', 'clarificare')->count() + 1;
            MailOutbox::create([
                'template' => 'client_clarification', 'to_email' => $q->email, 'to_name' => $q->name,
                'subject' => __('Avem nevoie de câteva detalii pentru cererea :ref', ['ref' => $q->reference], $q->locale),
                'payload' => ['quote_id' => $q->id, 'questions' => $questionKeys, 'text' => $freeText],
                'related_type' => 'quote', 'related_id' => $q->id, 'dedupe_key' => 'clarify:'.$q->id.':'.$n, 'next_attempt_at' => now(),
            ]);
            $q->update(['status' => 'info_necesare']);
            $lines = array_map(fn ($k) => '• '.Clarifications::QUESTIONS[$k], $questionKeys);
            if ($freeText !== '') {
                $lines[] = '• '.$freeText;
            }
            QuoteEvent::create(['quote_request_id' => $q->id, 'user_id' => $user->id, 'type' => 'clarificare', 'body' => "Clarificare cerută clientului (în limba ".$q->locale."):\n".implode("\n", $lines), 'data' => ['questions' => $questionKeys]]);
            AuditLog::record('cerere.clarificare', $q, ['intrebari' => $questionKeys]);
        });
    }

    private function assertDraftReady(Offer $offer): void
    {
        if (! $offer->isEditable()) {
            throw new RuntimeException('Revizia nu mai este în ciornă.');
        }
        if (! ($offer->result['ok'] ?? false)) {
            throw new RuntimeException('Calculul nu este complet: completați valorile lipsă sau cereți clarificări.');
        }
        if ($offer->inputs_hash !== $offer->computeHash()) {
            throw new RuntimeException('Recalculați oferta înainte de aprobare.');
        }
        if (($offer->rateCard?->status) !== 'aprobat') {
            throw new RuntimeException('Versiunea de tarife folosită nu este aprobată.');
        }
    }

    private function event(QuoteRequest $q, User $user, string $type, string $body): void
    {
        QuoteEvent::create(['quote_request_id' => $q->id, 'user_id' => $user->id, 'type' => $type, 'body' => $body]);
    }
}

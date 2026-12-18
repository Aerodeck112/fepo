<?php

namespace App\Services\Crm;

use App\Models\AuditLog;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmOpportunity;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Preia în CRM o cerere venită din site: companie și contact (cu deduplicare), lead cu sursa și UTM,
 * iar pentru cererile de ofertă o oportunitate în „Cerere nouă”. Idempotent pe cerere.
 * Nu completează nicio valoare comercială.
 */
class LeadIntake
{
    private const SEARCH_ENGINES = ['google.', 'bing.com', 'duckduckgo.com', 'yahoo.', 'yandex.', 'ecosia.org', 'baidu.com', 'seznam.cz', 'qwant.com', 'startpage.com'];

    public function fromQuote(QuoteRequest $q): ?CrmOpportunity
    {
        if ($lead = CrmLead::where('quote_request_id', $q->id)->first()) {
            return $this->opportunityOf($lead, $q);
        }
        try {
            [$lead, $opportunity, $created] = DB::transaction(function () use ($q) {
                $company = $this->company($q);
                $contact = $this->contact($q, $company);
                $lead = CrmLead::create($this->attribution($q) + [
                    'form_kind' => $q->kind === 'contact' ? 'contact' : ($q->source === 'asistent_ai' ? 'assistant' : 'rfq'),
                    'status' => 'nou', 'company_id' => $company?->id ?? $contact->company_id, 'contact_id' => $contact->id,
                    'quote_request_id' => $q->id, 'locale' => $q->locale,
                ]);
                $lead->log('sistem', ($q->kind === 'contact' ? 'Mesaj' : 'Cerere de ofertă').' '.$q->reference.' primit(ă) prin '.$q->source.'.', ['quote_request_id' => $q->id], null);
                if ($q->kind === 'contact') {
                    return [$lead, null, false];
                }
                $o = CrmOpportunity::create([
                    'title' => mb_substr($q->reference.' – '.($q->company ?: $q->name), 0, 255),
                    'company_id' => $lead->company_id, 'contact_id' => $contact->id, 'lead_id' => $lead->id, 'quote_request_id' => $q->id,
                    'stage' => CrmOpportunity::FIRST_STAGE, 'priority' => 'normala', 'assignee_id' => $q->assignee_id,
                    'service_key' => ($q->project_type ?? null) ?: ($q->process ?: null),
                    'country' => Normalize::country($q->delivery_country) ?? Normalize::country($q->country ?? data_get($q->meta, 'country')) ?? $company?->country,
                    'stage_changed_at' => now(), 'sort' => (int) CrmOpportunity::where('stage', CrmOpportunity::FIRST_STAGE)->max('sort') + 1,
                ]);
                $lead->update(['status' => 'convertit']);
                $o->log('sistem', 'Oportunitate creată automat din cererea '.$q->reference.'.', ['quote_request_id' => $q->id], null);

                return [$lead, $o, true];
            });
        } catch (UniqueConstraintViolationException) {
            // Două apeluri simultane pentru aceeași cerere: al doilea folosește ce a creat primul.
            $lead = CrmLead::where('quote_request_id', $q->id)->first();

            return $lead ? $this->opportunityOf($lead, $q) : null;
        }
        AuditLog::record('crm.lead.preluat', $lead, ['cerere' => $q->reference, 'oportunitate' => $opportunity?->id], null);
        if ($created) {
            $this->notifyNew($opportunity);
        }

        return $opportunity;
    }

    private function opportunityOf(CrmLead $lead, QuoteRequest $q): ?CrmOpportunity
    {
        return CrmOpportunity::where('quote_request_id', $q->id)->orderBy('id')->first() ?? $lead->opportunities()->orderBy('id')->first();
    }

    /** Coloană reală a cererii, dacă există; altfel aceeași cheie din `meta` (pentru formularele mai noi). */
    private function field(QuoteRequest $q, string $key): ?string
    {
        $v = $q->getAttribute($key) ?? data_get($q->meta, $key);

        return is_scalar($v) && trim((string) $v) !== '' ? trim((string) $v) : null;
    }

    private function company(QuoteRequest $q): ?CrmCompany
    {
        return $this->resolveCompany([
            'name' => $q->company, 'vat' => $this->field($q, 'vat'), 'website' => $this->field($q, 'website'), 'email' => $q->email,
            'country' => $this->field($q, 'country') ?? $q->delivery_country, 'city' => $this->field($q, 'city'), 'owner_id' => $q->assignee_id,
        ]);
    }

    private function contact(QuoteRequest $q, ?CrmCompany $company): CrmContact
    {
        return $this->resolveContact(['name' => $q->name, 'email' => $q->email, 'phone' => $q->phone, 'position' => $this->field($q, 'position')], $company);
    }

    /**
     * Găsește sau creează compania. Ordinea deduplicării: CUI, apoi domeniul (site sau email care nu e de la un
     * furnizor gratuit), apoi denumirea normalizată. Chei: name, vat, website, email, country, city, phone, owner_id.
     */
    public function resolveCompany(array $c): ?CrmCompany
    {
        $name = trim((string) ($c['name'] ?? ''));
        $vat = Normalize::vat($c['vat'] ?? null);
        $website = trim((string) ($c['website'] ?? '')) ?: null;
        $domain = Normalize::domain($website) ?? Normalize::emailDomain($c['email'] ?? null);
        $normalized = $name !== '' ? Normalize::name($name) : '';
        $found = $vat ? CrmCompany::where('vat', $vat)->orderBy('id')->first() : null;
        // Domeniul sau numele identifică aceeași companie doar dacă nu contrazic un CUI deja cunoscut.
        $compatible = fn ($query) => $vat ? $query->where(fn ($w) => $w->whereNull('vat')->orWhere('vat', $vat)) : $query;
        if (! $found && $domain) {
            $found = $compatible(CrmCompany::where('domain', $domain))->orderBy('id')->first();
        }
        if (! $found && $normalized !== '') {
            $found = $compatible(CrmCompany::where('normalized_name', $normalized))->orderBy('id')->first();
        }
        $extra = [
            'vat' => $vat, 'domain' => $domain, 'website' => $website ? mb_substr($website, 0, 190) : null,
            'country' => Normalize::country($c['country'] ?? null), 'city' => filled($c['city'] ?? null) ? mb_substr(trim((string) $c['city']), 0, 255) : null,
            'phone' => filled($c['phone'] ?? null) ? mb_substr(trim((string) $c['phone']), 0, 40) : null,
        ];
        if ($found) {
            // Completează doar câmpurile goale; nu suprascrie ce a introdus personalul.
            $fill = array_filter($extra, fn ($v, $k) => $v !== null && blank($found->{$k}), ARRAY_FILTER_USE_BOTH);
            if ($fill) {
                $found->update($fill);
            }

            return $found;
        }
        if ($name === '') {
            return null; // persoană fără firmă declarată: rămâne doar contactul
        }

        return CrmCompany::create(['name' => mb_substr($name, 0, 255), 'normalized_name' => $normalized, 'owner_id' => $c['owner_id'] ?? null] + $extra);
    }

    /** Găsește sau creează contactul: după email, apoi după telefon. Chei: name, email, phone, position. */
    public function resolveContact(array $c, ?CrmCompany $company): CrmContact
    {
        $email = Normalize::email($c['email'] ?? null);
        $phone = Normalize::phone($c['phone'] ?? null);
        $found = $email ? CrmContact::where('normalized_email', $email)->orderBy('id')->first() : null;
        if (! $found && $phone) {
            // Același telefon înseamnă aceeași persoană doar dacă nu are deja altă adresă de email.
            $found = CrmContact::where('normalized_phone', $phone)->when($email, fn ($w) => $w->whereNull('normalized_email'))->orderBy('id')->first();
        }
        $extra = [
            'company_id' => $company?->id, 'position' => filled($c['position'] ?? null) ? mb_substr(trim((string) $c['position']), 0, 120) : null,
            'email' => $email ? mb_substr(trim((string) $c['email']), 0, 190) : null, 'normalized_email' => $email,
            'phone' => filled($c['phone'] ?? null) ? mb_substr(trim((string) $c['phone']), 0, 40) : null, 'normalized_phone' => $phone,
        ];
        if ($found) {
            $fill = array_filter($extra, fn ($v, $k) => $v !== null && blank($found->{$k}), ARRAY_FILTER_USE_BOTH);
            if ($fill) {
                $found->update($fill);
            }

            return $found;
        }

        return CrmContact::create(['name' => mb_substr(trim((string) ($c['name'] ?? '')) ?: ($email ?? 'Contact'), 0, 255)] + $extra);
    }

    /** Sursa lead-ului: UTM dacă există, altfel motor de căutare / site care a trimis vizitatorul, altfel direct. */
    private function attribution(QuoteRequest $q): array
    {
        $m = fn (string $k, int $max) => ($v = data_get($q->meta, $k)) !== null && is_scalar($v) && trim((string) $v) !== '' ? mb_substr(trim((string) $v), 0, $max) : null;
        $utm = $m('utm_source', 120);
        $ref = Normalize::host($m('referrer', 500));
        $own = Normalize::host(config('app.url'));
        if ($ref && $own && ($ref === $own || str_ends_with($ref, '.'.$own))) {
            $ref = null;
        }
        $source = 'direct';
        if ($utm) {
            $source = strtolower($utm);
        } elseif ($ref) {
            $source = 'referral';
            foreach (self::SEARCH_ENGINES as $s) {
                if (str_contains($ref, $s)) {
                    $source = 'organic';
                    break;
                }
            }
        }

        return [
            'source' => mb_substr($source, 0, 80), 'source_detail' => $q->source ? mb_substr((string) $q->source, 0, 120) : null,
            'utm_source' => $utm, 'utm_medium' => $m('utm_medium', 120), 'utm_campaign' => $m('utm_campaign', 190),
            'utm_term' => $m('utm_term', 190), 'utm_content' => $m('utm_content', 190),
            'landing_page' => $m('landing', 255), 'referrer_host' => $ref,
        ];
    }

    /** Notificare în panou: responsabilul cererii sau, dacă nu există, echipa de vânzări și administratorii. */
    private function notifyNew(CrmOpportunity $o): void
    {
        $ids = $o->assignee_id ? [$o->assignee_id] : User::where('is_active', true)->whereIn('role', ['admin', 'sales'])->pluck('id')->all();
        foreach ($ids as $id) {
            CrmNotification::notify($id, 'cerere_noua', 'Cerere nouă în CRM: '.$o->title, $o->crmUrl());
        }
    }
}

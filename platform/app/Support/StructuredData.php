<?php

namespace App\Support;

/** schema.org data built only from stored, real company information. */
class StructuredData
{
    public static function organization(): array
    {
        $phones = setting('company.phones', []);
        $emails = setting('company.emails', []);
        $logo = media_item(setting('company.logo_id'));
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#organizatie',
            'name' => setting('company.name', 'FEPO'),
            'url' => url('/'),
            'inLanguage' => app()->getLocale(),
            'description' => lsetting('company.tagline'),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => setting('company.street'),
                'addressLocality' => setting('company.city'),
                'addressRegion' => setting('company.county'),
                'postalCode' => setting('company.postal_code'),
                'addressCountry' => setting('company.country', 'RO'),
            ]),
        ];
        if (setting('company.legal_name')) {
            $data['legalName'] = setting('company.legal_name');
        }
        if (setting('company.cui')) {
            $data['vatID'] = setting('company.cui');
        }
        if ($logo) {
            $data['logo'] = $logo->url();
            $data['image'] = $logo->url();
        }
        if (! empty($phones)) {
            $data['telephone'] = tel_href($phones[0]['number']) === 'tel:+' ? null : substr(tel_href($phones[0]['number']), 4);
            $data['contactPoint'] = array_map(fn ($p) => [
                '@type' => 'ContactPoint',
                'telephone' => substr(tel_href($p['number']), 4),
                'contactType' => $p['label'] === 'Tehnic' ? 'technical support' : 'sales',
                'availableLanguage' => ['ro'],
            ], $phones);
        }
        if (! empty($emails)) {
            $data['email'] = $emails[0]['email'];
        }
        $same = array_values(array_filter([setting('social.facebook'), setting('social.linkedin')]));
        if ($same) {
            $data['sameAs'] = $same;
        }
        if (setting('group.name')) {
            $data['parentOrganization'] = array_filter(['@type' => 'Organization', 'name' => setting('group.name'), 'url' => setting('group.url')]);
        }

        return array_filter($data, fn ($v) => $v !== null && $v !== []);
    }

    public static function breadcrumbs(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn ($it, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => $it[1],
            ], $items, array_keys($items)),
        ];
    }

    /** Paginile de serviciu FEPO (cheile de traducere ale paginilor din database/content/fepo.php). */
    public const SERVICE_PAGES = ['analize-tehnice', 'proiectare', 'realizare-stante', 'matrite', 'proiecte-industriale-speciale'];

    /**
     * Întrebările pe care le afișează secțiunile „faq” ale unei pagini, cu aceeași selecție ca resources/views/sections/faq.blade.php
     * (publicate, în limba curentă, opțional pe categorie), fără dubluri.
     */
    public static function faqsShown(array $sections): \Illuminate\Support\Collection
    {
        $out = collect();
        foreach ($sections as $s) {
            if (($s['type'] ?? null) !== 'faq' || ! view()->exists('sections.faq')) {
                continue;
            }
            $q = \App\Models\Faq::published();
            if (! empty($s['data']['category'])) {
                $q->where('category', $s['data']['category']);
            }
            $out = $out->concat($q->get());
        }

        return $out->unique('id')->values();
    }

    public static function faq($faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => self::plain($f->answer)],
            ])->values()->all(),
        ];
    }

    /** Service pentru o pagină de serviciu din CMS: doar nume, descrierea paginii, furnizor și aria deservită. */
    public static function servicePage(string $name, ?string $description, string $url): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $name,
            'description' => $description,
            'provider' => ['@id' => url('/').'#organizatie'],
            'areaServed' => 'RO',
            'url' => $url,
        ]);
    }

    /** Răspunsul afișat (Markdown) ca text simplu. */
    private static function plain(?string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) md($text)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    public static function service($service): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->summary,
            'provider' => ['@id' => url('/').'#organizatie'],
            'areaServed' => 'RO',
            'url' => service_url($service),
        ];
    }
}

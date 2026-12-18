<?php

namespace Tests\Feature;

use App\Support\Locales;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Brief §5: HTML randat pe server, canonical propriu, hreflang reciproc și x-default, sitemap pentru conținutul indexabil,
 * metadate în limitele proiectului (titlu ≤ 70, descriere 70–170) și fără duplicate.
 */
class SeoTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{title: string, desc: string, canonical: ?string, alts: array<string, string>, lang: ?string, h1: int, robots: ?string}> */
    private function crawl(): array
    {
        preg_match_all('~<loc>([^<]+)</loc>~', $this->get('/sitemap.xml')->assertOk()->getContent(), $m);
        $pages = [];
        foreach ($m[1] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('~<title>(.*?)</title>~s', $html, $t);
            preg_match('~<meta name="description" content="([^"]*)"~', $html, $d);
            preg_match('~<link rel="canonical" href="([^"]+)"~', $html, $c);
            preg_match('~<meta name="robots" content="([^"]+)"~', $html, $r);
            preg_match('~<html lang="([a-z]+)"~', $html, $l);
            preg_match_all('~<link rel="alternate" hreflang="([a-z\-]+)" href="([^"]+)"~', $html, $a);
            $pages[$url] = [
                'title' => html_entity_decode($t[1] ?? '', ENT_QUOTES), 'desc' => html_entity_decode($d[1] ?? '', ENT_QUOTES),
                'canonical' => $c[1] ?? null, 'robots' => $r[1] ?? null, 'lang' => $l[1] ?? null,
                'alts' => array_combine($a[1], $a[2]), 'h1' => preg_match_all('~<h1[\s>]~', $html),
            ];
        }

        return $pages;
    }

    public function test_every_indexable_page_has_valid_unique_metadata_and_reciprocal_hreflang(): void
    {
        $pages = $this->crawl();
        $this->assertGreaterThanOrEqual(17, count($pages));
        foreach ($pages as $url => $p) {
            $this->assertSame($url, $p['canonical'], "canonical: $url");
            $this->assertStringNotContainsString('noindex', (string) $p['robots'], "noindex în sitemap: $url");
            $this->assertSame(1, $p['h1'], "un singur h1: $url");
            $this->assertLessThanOrEqual(70, mb_strlen($p['title']), "titlu: $url ({$p['title']})");
            $this->assertGreaterThanOrEqual(70, mb_strlen($p['desc']), "descriere scurtă: $url");
            $this->assertLessThanOrEqual(170, mb_strlen($p['desc']), "descriere lungă: $url");
            // Cu o singură limbă activă nu se emit etichete hreflang; apar împreună cu x-default când se activează a doua limbă.
            if ($p['alts']) {
                $this->assertArrayHasKey('x-default', $p['alts'], $url);
            }
            foreach ($p['alts'] as $lang => $alt) {
                if ($lang === 'x-default') {
                    continue;
                }
                $this->assertArrayHasKey($alt, $pages, "hreflang spre o pagină din afara sitemap-ului: $url → $alt");
                $this->assertSame($lang, $pages[$alt]['lang'], "limba paginii $alt");
                $this->assertSame($url, $pages[$alt]['alts'][$p['lang']] ?? null, "hreflang nereciproc: $url ↔ $alt");
            }
        }
        foreach (['title', 'desc'] as $field) {
            $values = array_column($pages, $field);
            $this->assertSame(array_unique($values), $values, "$field duplicat: ".implode(' | ', array_diff_assoc($values, array_unique($values))));
        }
    }

    public function test_robots_lists_the_sitemap_and_hides_private_routes_in_every_language(): void
    {
        $this->assertFileDoesNotExist(public_path('robots.txt'), 'un robots.txt static ar acoperi regulile generate');
        $robots = $this->get('/robots.txt')->assertOk()->getContent();
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $robots);
        foreach (['/admin', '/asistent/', '/dezabonare/'] as $p) {
            $this->assertStringContainsString("Disallow: $p\n", $robots);
        }
        foreach (Locales::all() as $code => $l) {
            $this->assertStringContainsString('Disallow: '.Locales::prefix($code).'/'.$l['segments']['sent']."\n", $robots);
        }
        $this->app['env'] = 'staging';
        $this->assertSame("User-agent: *\nDisallow: /\n", $this->get('/robots.txt')->getContent());
        $this->app['env'] = 'testing';
    }

    /** @return array{0: list<array<string, mixed>>, 1: string} blocurile JSON-LD ale paginii, decodate (JSON valid, cu nonce) */
    private function jsonLd(string $url): array
    {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match_all('~<script type="application/ld\+json" nonce="[^"]+">(.*?)</script>~s', $html, $m);
        $this->assertSame(substr_count($html, 'application/ld+json'), count($m[1]), "JSON-LD fără nonce: $url");

        return [array_map(fn ($j) => json_decode($j, true, 512, JSON_THROW_ON_ERROR), $m[1]), $html];
    }

    public function test_service_pages_emit_service_and_faq_structured_data_for_what_they_show(): void
    {
        $org = url('/').'#organizatie';
        foreach (['analize-tehnice', 'proiectare', 'realizare-stante', 'matrite', 'proiecte-industriale-speciale'] as $slug) {
            [$blocks, $html] = $this->jsonLd('/'.$slug);
            $byType = array_column($blocks, null, '@type');
            $this->assertSame($org, $byType['LocalBusiness']['@id'], $slug);

            $this->assertArrayHasKey('Service', $byType, "Service lipsă: $slug");
            $service = $byType['Service'];
            preg_match('~<meta name="description" content="([^"]*)"~', $html, $d);
            $this->assertSame(html_entity_decode($d[1], ENT_QUOTES), $service['description'], $slug);
            $this->assertSame(['@id' => $org], $service['provider']);
            $this->assertSame('RO', $service['areaServed']);
            $this->assertSame(url('/'.$slug), $service['url']);
            $this->assertSame([], array_diff(array_keys($service), ['@context', '@type', 'name', 'description', 'provider', 'areaServed', 'url']), 'fără prețuri, evaluări sau alte atribute');

            // FAQPage există exact când pagina afișează întrebări, cu aceleași întrebări
            preg_match_all('~<summary>(.*?)</summary>~s', $html, $q);
            $shown = array_map(fn ($t) => html_entity_decode(trim($t), ENT_QUOTES), $q[1]);
            if ($shown === []) {
                $this->assertArrayNotHasKey('FAQPage', $byType, $slug);

                continue;
            }
            $this->assertSame($shown, array_column($byType['FAQPage']['mainEntity'], 'name'), $slug);
            foreach ($byType['FAQPage']['mainEntity'] as $item) {
                $this->assertSame('Question', $item['@type']);
                $this->assertNotSame('', $item['acceptedAnswer']['text']);
                $this->assertSame(strip_tags($item['acceptedAnswer']['text']), $item['acceptedAnswer']['text']);
            }
        }
        [$blocks] = $this->jsonLd('/proiectare');
        $faq = array_column($blocks, null, '@type')['FAQPage'];
        $this->assertContains('Ce formate de fișiere acceptați?', array_column($faq['mainEntity'], 'name'));
        $this->assertNotContains('Ce trebuie să trimit pentru o analiză tehnică?', array_column($faq['mainEntity'], 'name'), 'doar categoria paginii');

        // paginile fără întrebări și fără rol de serviciu nu primesc aceste tipuri
        foreach (['/', '/despre-noi', '/contact'] as $u) {
            [$blocks] = $this->jsonLd($u);
            $types = array_column($blocks, '@type');
            $this->assertNotContains('Service', $types, $u);
            $this->assertNotContains('FAQPage', $types, $u);
        }
    }
}

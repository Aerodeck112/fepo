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
}

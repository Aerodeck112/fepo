<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Conținutul și structura site-ului public FEPO, așa cum le instalează FepoSeeder.
 */
class FepoSiteTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/', '/despre-noi', '/servicii', '/analize-tehnice', '/proiectare', '/realizare-stante', '/matrite',
        '/proiecte-industriale-speciale', '/procesul-de-fabricatie', '/calitate', '/proiecte', '/argento-group', '/job',
        '/solicita-oferta', '/contact', '/politica-de-confidentialitate', '/politica-cookies'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_every_page_renders_with_one_h1_and_fepo_branding(): void
    {
        foreach (self::PAGES as $u) {
            $html = $this->get($u)->assertOk()->getContent();
            $this->assertSame(1, preg_match_all('~<h1[\s>]~', $html), "un singur h1: $u");
            $this->assertStringContainsString('FEPO', $html, $u);
            $this->assertStringContainsString('Developed by VITIM SRL', $html, $u);
            $this->assertStringNotContainsString('ARGENTO GROUP', $html, "marca veche în $u");
        }
        $this->get('/nu-exista-pagina')->assertNotFound();
    }

    public function test_urls_of_the_old_site_are_kept_or_redirected(): void
    {
        // Adresele paginilor din site-ul WordPress rămân aceleași.
        foreach (['/despre-noi', '/servicii', '/proiectare', '/realizare-stante', '/analize-tehnice', '/proiecte-industriale-speciale', '/proiecte', '/job', '/contact'] as $u) {
            $this->get($u)->assertOk();
        }
        foreach ((require database_path('content/fepo.php'))['redirects'] as [$from, $to]) {
            $this->get($from)->assertStatus(301)->assertRedirect($to);
        }
    }

    public function test_home_tells_the_story_and_labels_the_3d_model_as_illustrative(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (['Aici începe producția.', 'Fiecare piesă metalică începe cu ingineria.', 'data-hero-scroll', 'data-story', 'data-process', 'data-chain', 'Member of Argento Group', 'Solicită o ofertă'] as $s) {
            $this->assertStringContainsString($s, $html, $s);
        }
        $this->assertMatchesRegularExpression('~Model 3D ilustrativ|[Mm]odel demonstrativ~u', $html);
    }

    public function test_no_invented_legal_or_technical_data_is_published(): void
    {
        // Datele juridice se completează manual din administrare; până atunci nu apar pe site.
        foreach (['company.cui', 'company.reg_com', 'company.legal_name'] as $key) {
            $this->assertTrue(blank(setting($key)), $key);
        }
        $all = '';
        foreach (self::PAGES as $u) {
            $all .= $this->get($u)->getContent();
        }
        foreach (['ISO 9001', 'IATF', 'ISO 14001', 'J40/', 'tone-forță'] as $s) {
            $this->assertStringNotContainsString($s, $all, "afirmație nefundamentată: $s");
        }
    }

    public function test_only_romanian_is_public_until_other_languages_are_enabled(): void
    {
        $this->assertSame(['ro'], Setting::get('locales.enabled'));
        $this->get('/en')->assertNotFound();
        $this->get('/de/kontakt')->assertNotFound();
        $this->assertStringNotContainsString('hreflang="en"', $this->get('/')->getContent());
    }

    public function test_sitemap_lists_every_published_page_once(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        preg_match_all('~<loc>([^<]+)</loc>~', $xml, $m);
        $this->assertSame(array_unique($m[1]), $m[1]);
        $this->assertGreaterThanOrEqual(Page::where('status', 'published')->count(), count($m[1]));
        foreach (['/proiectare', '/realizare-stante', '/matrite', '/proiecte'] as $u) {
            $this->assertContains(url($u), $m[1], $u);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Technology;
use App\Models\User;
use App\Support\Locales;
use Database\Seeders\EditorialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Paginile editoriale din brief (§4, §9): grup și companii, capacități, piese, industrii, proiecte, calitate, resurse și ghiduri.
 */
class EditorialTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function keys(): array
    {
        return array_keys(require base_path('database/content/editorial/slugs.php'));
    }

    private function html(string $url): string
    {
        return $this->get($url)->assertOk()->getContent();
    }

    private function main(string $html): string
    {
        preg_match('~<main[^>]*>(.*)</main>~s', $html, $m);

        return $m[1] ?? '';
    }

    public function test_every_editorial_page_exists_in_every_language_with_hreflang_and_resolved_links(): void
    {
        $this->assertCount(18, $this->keys());
        foreach (Locales::enabled() as $loc) {
            foreach ($this->keys() as $key) {
                $page = Page::where('translation_key', $key)->where('locale', $loc)->where('status', 'published')->first();
                $this->assertNotNull($page, "$key ($loc)");
                $html = $this->html($page->url());
                $this->assertSame(7, substr_count($html, 'rel="alternate" hreflang="') - 1, "hreflang: $key ($loc)");
                $this->assertStringNotContainsString('{page:', $html, $key);
                $this->assertStringNotContainsString('{tech:', $html, $key);
                $this->assertDoesNotMatchRegularExpression('~Argento Metal|ARGENTO METAL~', $html, $key);
                $this->assertStringContainsString('<html lang="'.$loc.'"', $html);
            }
        }
    }

    public function test_menus_lead_to_the_new_pages_in_every_language(): void
    {
        foreach (Locales::enabled() as $loc) {
            $header = MenuItem::where('locale', $loc)->where('menu', 'header')->where('is_button', false)->orderBy('sort')->pluck('url')->all();
            $this->assertSame([page_url('tehnologii', $loc), page_url('piese', $loc), page_url('industrii', $loc), page_url('calitate', $loc), page_url('grup', $loc), page_url('contact', $loc)],
                array_map(fn ($u) => url($u), $header), $loc);
            $footer = MenuItem::where('locale', $loc)->where('menu', 'footer')->pluck('url')->map(fn ($u) => url($u))->all();
            foreach (['capacitati', 'proiecte', 'resurse'] as $key) {
                $this->assertContains(page_url($key, $loc), $footer, "$key ($loc)");
            }
        }
    }

    public function test_seeder_is_idempotent(): void
    {
        $pages = Page::count();
        $menus = MenuItem::count();
        (new EditorialSeeder)->run();
        $this->assertSame($pages, Page::count());
        $this->assertSame($menus, MenuItem::count());
    }

    public function test_subpages_have_the_parent_in_the_breadcrumb(): void
    {
        $html = $this->html('/grup/fepo');
        $this->assertStringContainsString('"position":2,"name":"Grup","item":"'.url('/grup').'"', $html);
        $this->assertStringContainsString('"position":3,"name":"FEPO"', $html);
        $this->assertMatchesRegularExpression('~class="crumbs".*href="'.preg_quote(url('/grup'), '~').'"~s', $html);

        $de = Page::where('translation_key', 'ghid-zincare')->where('locale', 'de')->first();
        $this->assertStringStartsWith('/de/'.Page::where('translation_key', 'resurse')->where('locale', 'de')->value('slug').'/', $de->path());
        $this->assertStringContainsString('"position":2', $this->html($de->url()));
    }

    public function test_company_pages_list_their_processes_and_identification(): void
    {
        $stamping = Technology::byProcess('stantare_progresiva');
        $zinc = Technology::where('key', 'zincare-electrolitica')->first();
        $this->get('/grup/grup-simex')->assertOk()->assertSee($stamping->url(), false)->assertSee('RO14953210')->assertSee('GRUP SIMEX SRL');
        $elgarom = $this->html('/grup/elgarom');
        $this->assertStringContainsString($zinc->url(), $elgarom);
        $this->assertStringNotContainsString('RO14953210', $this->main($elgarom)); // datele fiscale sunt ale operatorului, nu ale fiecărei companii
        $this->get('/en/group/fepo')->assertOk()->assertSee('About FEPO');
    }

    public function test_claims_registry_controls_editorial_values(): void
    {
        $papuci = page_url('papuci-de-reazem');
        $this->get($papuci)->assertSee('71217');
        $this->get(page_url('capacitati'))->assertSee('63–315')->assertSee('1950 × 1000 × 450');

        Claim::where('key', 'produs.papuci.catalog')->update(['status' => 'respins']);
        Claim::where('key', 'stantare.prese')->update(['status' => 'nevalidat']);
        $this->get($papuci)->assertOk()->assertDontSee('71217');
        $this->get(page_url('capacitati'))->assertOk()->assertDontSee('63–315')->assertSee('1950 × 1000 × 450');

        // afirmațiile din catalogul vechi care cer documente nu apar
        foreach (['produs.papuci.ce', 'produs.papuci.eta', 'produs.papuci.test-coroziune'] as $k) {
            $this->assertSame('nevalidat', Claim::where('key', $k)->value('status'), $k);
        }
        $this->get($papuci)->assertDontSee('ETA-')->assertDontSee('marcaj CE');
    }

    public function test_targeted_sectors_are_not_presented_as_clients(): void
    {
        $html = $this->main($this->html(page_url('industrii')));
        $this->assertStringContainsString('lcard', $html);
        foreach (['Meusburger', 'voestalpine', 'Bosch', 'Hoffmann', 'Walter', 'Büttner'] as $partner) {
            $this->assertStringNotContainsString($partner, $html);
        }
        Claim::where('key', 'stantare.sectoare-vizate')->update(['status' => 'nevalidat']);
        $this->assertStringNotContainsString('lcard', $this->main($this->html(page_url('industrii'))));
    }

    /** Decizia beneficiarului: companiile se numesc doar unde e vorba de grup; altfel vorbește ARGENTO GROUP. */
    public function test_commercial_editorial_pages_speak_as_argento_group(): void
    {
        $group = ['grup', 'grup-simex', 'fepo', 'elgarom', 'calitate', 'capacitati']; // grupul, titularul certificatelor, matricea proceselor
        foreach (Locales::enabled() as $loc) {
            foreach (array_diff($this->keys(), $group) as $key) {
                $main = $this->main($this->html(page_url($key, $loc)));
                $this->assertDoesNotMatchRegularExpression('~Grup Simex|GRUP SIMEX|FEPO|ELGAROM|Elgarom~', $main, "$key ($loc)");
            }
        }
        // limitele tehnice nu sunt atribuite pe companii
        preg_match('~<table class="cap-table cap-table--wide">.*?</table>~s', $this->html(page_url('capacitati')), $t);
        $this->assertDoesNotMatchRegularExpression('~Grup Simex|ELGAROM~', $t[0]);
    }

    public function test_old_site_addresses_redirect_to_the_new_pages(): void
    {
        $this->get('/despre-noi')->assertStatus(301)->assertRedirect('/grup');
        $this->get('/coltar-metalic')->assertStatus(301)->assertRedirect('/piese-si-aplicatii/coltar-metalic');
        $this->get('/produse-stantate')->assertStatus(301)->assertRedirect('/piese-si-aplicatii');
        $this->get('/definitii-argento-group')->assertStatus(301)->assertRedirect('/resurse-tehnice#glosar');
        $this->get('/hu/papuc-de-reazem-sarcini-grele')->assertStatus(301)->assertRedirect(page_url('papuci-de-reazem', 'hu'));
        // paginile de confirmare și aliasurile Odoo care dădeau 404
        $this->get('/en/contactus-thank-you')->assertStatus(301)->assertRedirect(page_url('contact', 'en'));
        $this->get('/hu/politica-de-cookies')->assertStatus(301)->assertRedirect(page_url('politica-cookies', 'hu'));
        $this->get('/en/stampare-metal')->assertStatus(301)->assertRedirect(Technology::byProcess('stantare_progresiva')->url('en'));
        $this->get('/productie')->assertStatus(301)->assertRedirect(Technology::byProcess('productie_piese')->url('ro'));
    }

    public function test_sitemap_lists_editorial_pages_and_subpages(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (['/grup/fepo', '/en/group', '/resurse-tehnice/stantare-sau-taiere-laser'] as $p) {
            $this->assertStringContainsString('<loc>'.url($p).'</loc>', $xml, $p);
        }
    }

    public function test_guides_render_tables_and_labelled_illustrations(): void
    {
        $html = $this->html(page_url('ghid-cost-stanta'));
        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('illus--cost-curve', $html);
        app()->setLocale('fr');
        $fr = $this->html(page_url('ghid-zincare', 'fr'));
        $this->assertStringContainsString('aria-label="'.e(__('Ilustrație: secțiune prin piesa zincată – oțel, strat de zinc, pasivare și etanșare')).'"', $fr);
        $this->assertStringContainsString('Illustration :', $fr);
        app()->setLocale('ro');
        $this->assertStringContainsString('id="glosar"', $this->html(page_url('resurse')));
    }

    public function test_admin_accepts_subpages_but_not_under_routed_segments(): void
    {
        $u = User::forceCreate(['name' => 'Admin Test', 'email' => 'a@test.ro', 'password' => bcrypt('x'), 'role' => 'admin', 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
        $admin = $this->actingAs($u)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);

        $admin->post(route('admin.pages.store'), ['title' => 'Ghid nou', 'slug' => 'resurse-tehnice/ghid-nou', 'template' => 'standard'])->assertSessionHasNoErrors();
        $this->assertTrue(Page::where('slug', 'resurse-tehnice/ghid-nou')->exists());
        foreach (['tehnologii/ceva', 'proiecte/ceva', 'admin/ceva', 'en/ceva', 'a/b/c', 'Grup/X'] as $bad) {
            $admin->post(route('admin.pages.store'), ['title' => 'X', 'slug' => $bad, 'template' => 'standard'])->assertSessionHasErrors('slug');
        }
    }

    /** Decizia beneficiarului (09.12.2026): în română se scrie „ștanță” sau „matriță”, nu „sculă”. */
    public function test_romanian_pages_never_say_scula(): void
    {
        $xml = $this->get('/sitemap.xml')->getContent();
        preg_match_all('~<loc>([^<]+)</loc>~', $xml, $m);
        $ro = array_filter($m[1], fn ($u) => ! preg_match('~^'.preg_quote(url('/'), '~').'/(en|de|hu|bg|it|fr)(/|$)~', $u));
        $this->assertGreaterThan(20, count($ro));
        foreach ($ro as $u) {
            $html = str_replace('value="scula"', '', $this->html($u)); // cheia internă a opțiunii din formular
            $found = preg_match('/.{0,60}\bscul(?:a|ă|e|ei|ele|elor|erie)\b.{0,30}/iu', $html, $hit);
            $this->assertSame(0, $found, $u.': '.($hit[0] ?? ''));
        }
        $this->get('/resurse-tehnice/costul-sculei-si-seria')->assertNotFound(); // instalare nouă: adresa veche n-a existat
    }

    public function test_terminology_rule_keeps_meaning_and_identifiers(): void
    {
        $t = fn ($s) => \App\Support\Terminology::ro($s);
        $this->assertSame('Costul ștanței raportat la serie', $t('Costul sculei raportat la serie'));
        $this->assertSame('Ștanța, producția și finisajul', $t('Scula, producția și finisajul'));
        $this->assertSame('fără contact mecanic între electrod și piesă', $t('fără contact mecanic între sculă și piesă'));
        $this->assertSame('alegerea oțelului pentru ștanțe și matrițe', $t('alegerea oțelului de scule'));
        $this->assertSame('Execuție ștanță (matrițerie)', $t('Execuție sculă (sculerie)'));
        $this->assertSame("['sculerie' => 40, 'scula' => 'Ștanță / matriță']", $t("['sculerie' => 40, 'scula' => 'Ștanță / matriță (sculă)']"));
        $this->assertSame("text.\\n\\nȘtanțele FEPO", $t("text.\\n\\nSculele FEPO")); // după \\n scris literal
        $this->assertSame('{page:ghid-cost-scula}', $t('{page:ghid-cost-scula}'));
    }

    public function test_migration_updates_an_existing_install(): void
    {
        // o instalare făcută înainte de decizie: textele și adresa ghidului conțin „sculă”
        $page = Page::where('translation_key', 'ghid-cost-stanta')->where('locale', 'ro')->first();
        $page->forceFill(['translation_key' => 'ghid-cost-scula', 'slug' => 'resurse-tehnice/costul-sculei-si-seria', 'title' => 'Costul sculei raportat la serie',
            'published_data' => array_merge($page->published_data, ['title' => 'Costul sculei raportat la serie'])])->saveQuietly();
        $section = \App\Models\Section::where('page_id', Page::where('translation_key', 'resurse')->where('locale', 'ro')->value('id'))->where('type', 'cards')->first();
        $data = $section->data;
        $data['items'][2]['url'] = '{page:ghid-cost-scula}';
        $data['items'][2]['title'] = 'Costul sculei';
        $section->forceFill(['data' => $data])->saveQuietly();
        \App\Models\Setting::put('footer.text', 'ARGENTO GROUP: proiectarea sculelor și zincare.');

        (require database_path('migrations/2026_12_12_000100_terminologie_stanta.php'))->up();

        $page->refresh();
        $this->assertSame(['ghid-cost-stanta', 'resurse-tehnice/costul-stantei-si-seria', 'Costul ștanței raportat la serie'], [$page->translation_key, $page->slug, $page->title]);
        $this->get('/resurse-tehnice/costul-sculei-si-seria')->assertStatus(301)->assertRedirect('/resurse-tehnice/costul-stantei-si-seria');
        $this->get('/')->assertSee('proiectarea ștanțelor')->assertDontSee('sculelor');
        $this->get(page_url('resurse'))->assertSee('Costul ștanței')->assertSee('/resurse-tehnice/costul-stantei-si-seria', false);
    }
}

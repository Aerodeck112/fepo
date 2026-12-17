<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Media;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Technology;
use App\Support\Locales;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verificarea de paritate cu site-ul vechi (09.12.2026): ce exista pe argento-group.com există și pe site-ul nou.
 */
class ParitateTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_business_cards_from_the_printed_qr_codes_still_work(): void
    {
        foreach (['/narcis-pop' => 'Narcis Pop', '/dorin-botog' => 'Dorin Boțog', '/en/narcis-pop' => 'Chief Executive Officer', '/hu/dorin-botog' => 'Értékesítési igazgató'] as $url => $text) {
            $r = $this->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex')->assertSee($text);
            $r->assertSee('https://vcard.link/card/', false)->assertSee('linkedin.com/company/argento-group-romania', false)
                ->assertSee('facebook.com/profile.php?id=100087476215806', false)->assertSee('noindex', false);
        }
        $this->get('/narcis-pop')->assertSee('https://vcard.link/card/Dkdt.vcf', false);
        $this->get('/dorin-botog')->assertSee('https://vcard.link/card/Ddyv.vcf', false);
        $this->get('/ion-popescu')->assertNotFound();
        $this->assertStringNotContainsString('narcis-pop', $this->get('/sitemap.xml')->getContent());
    }

    public function test_footer_links_social_profiles_and_anpc(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('https://www.linkedin.com/company/argento-group-romania', $html);
        $this->assertStringContainsString('https://anpc.ro/ce-este-sal/', $html);
        $this->assertStringContainsString('"sameAs"', $html);
    }

    public function test_photos_from_the_old_site_are_in_the_library_with_alt_text_in_every_language(): void
    {
        $photos = require database_path('content/foto-arhiva.php');
        foreach ($photos as $file => $f) {
            $m = Media::where('original_name', $file.'.jpg')->first();
            $this->assertNotNull($m, $file);
            $this->assertSame($f['ro'], $m->alt);
            foreach (['en', 'de', 'hu', 'bg', 'it', 'fr'] as $l) {
                $this->assertSame($f[$l], $m->alt_i18n[$l] ?? null, "$file/$l");
            }
        }
    }

    public function test_solar_mounting_page_exists_in_every_language_with_its_gallery(): void
    {
        foreach (array_keys(Locales::all()) as $loc) {
            $p = Page::where('translation_key', 'fixari-fotovoltaice')->where('locale', $loc)->where('status', 'published')->first();
            $this->assertNotNull($p, $loc);
            $html = $this->get($p->url())->assertOk()->getContent();
            $this->assertSame(4, substr_count($html, 'class="gallery__item"'), $loc);
            $piese = Page::where('translation_key', 'piese')->where('locale', $loc)->first();
            $this->assertStringContainsString($p->url(), $this->get($piese->url())->getContent(), $loc);
        }
    }

    public function test_pages_show_the_old_site_content(): void
    {
        $this->get(page_url('grup'))->assertSee('Conducerea')->assertSee('Horațiu Abrudan')->assertSee('oameni de calitate');
        $this->get(page_url('grup-simex'))->assertSee('Hala de producție Grup Simex');
        $this->get(page_url('elgarom'))->assertSee('parteneri europeni')->assertSee('Apele de spălare');
        $this->get(page_url('industrii'))->assertSee('Electrocasnice')->assertSee('petrochimie');
        $this->get(page_url('resurse'))->assertSee('Stampare')->assertSee('Agrafare')->assertSee('Ambutisare la rece și la cald');
        $this->get(page_url('coltar-metalic'))->assertSee('coltar-metalic', false);
        $tech = fn (string $p) => Technology::byProcess($p)->url();
        $this->get($tech('productie_piese'))->assertSee('sudură robotizată')->assertSee('Din producția noastră');
        $this->get($tech('proiectare_stante'))->assertSee('Ștanțe executate în grup')->assertSee('consultanță de proiectare');
        $this->get($tech('zincare_electrolitica'))->assertSee('Linia de zincare în imagini');
        $this->get('/de/'.Locales::all()['de']['segments']['technologies'].'/'.Technology::byProcess('productie_piese')->tr('slug', 'de'))->assertSee('Roboterschweißen');
        foreach (['productie.sudura', 'zincare.parteneri-europeni', 'zincare.tratare-ape', 'produs.fixari-fotovoltaice', 'proiectare.consultanta'] as $k) {
            $this->assertSame('aprobat', Claim::where('key', $k)->value('status'), $k);
        }
    }

    public function test_migration_brings_an_existing_install_up_to_date_and_is_idempotent(): void
    {
        // o instalare de dinainte: fără conducere, fără fotografia halei, cu redirecționarea cărților de vizită spre Grup
        $grup = Page::where('translation_key', 'grup')->where('locale', 'ro')->first();
        $portrait = Media::where('original_name', 'portret-narcis-pop.jpg')->value('id');
        Section::where('page_id', $grup->id)->get()->filter(fn ($s) => in_array($portrait, array_column($s->data['items'] ?? [], 'image')))->each->delete();
        $grup->refresh()->publish(null);
        $simex = Page::where('translation_key', 'grup-simex')->where('locale', 'en')->first();
        Section::where('page_id', $simex->id)->where('type', 'photo_band')->delete();
        $simex->refresh()->publish(null);
        $res = Page::where('translation_key', 'resurse')->where('locale', 'it')->first();
        $g = Section::where('page_id', $res->id)->where('type', 'glossary')->first();
        $g->update(['data' => array_merge($g->data, ['items' => array_slice($g->data['items'], 0, 23)])]);
        $res->refresh()->publish(null);
        Redirect::create(['from_path' => '/narcis-pop', 'to_url' => '/grup', 'status_code' => 301]);
        Setting::forget('cards.people');
        Setting::flush();
        $count = Section::count();

        $m = require database_path('migrations/2026_12_13_000100_paritate_site_vechi.php');
        $m->up();
        $m->up(); // a doua rulare nu mai adaugă nimic

        $this->assertSame($count + 2, Section::count()); // conducerea și fotografia halei; termenii intră în glosarul existent
        $this->get(page_url('grup'))->assertSee('Conducerea');
        $this->get('/en/'.$simex->slug)->assertSee('Grup Simex production hall');
        $this->assertCount(28, Section::where('page_id', $res->id)->where('type', 'glossary')->first()->data['items']);
        $this->get('/narcis-pop')->assertOk()->assertSee('Narcis Pop');
    }

    public function test_migration_leaves_pages_with_unpublished_admin_changes_alone(): void
    {
        $grup = Page::where('translation_key', 'grup')->where('locale', 'ro')->first();
        $portrait = Media::where('original_name', 'portret-narcis-pop.jpg')->value('id');
        Section::where('page_id', $grup->id)->get()->filter(fn ($s) => in_array($portrait, array_column($s->data['items'] ?? [], 'image')))->each->delete();
        $grup->forceFill(['has_unpublished_changes' => true])->saveQuietly();
        $count = Section::where('page_id', $grup->id)->count();

        (require database_path('migrations/2026_12_13_000100_paritate_site_vechi.php'))->up();

        $this->assertSame($count, Section::where('page_id', $grup->id)->count());
    }

    public function test_light_logo_and_old_urls_without_a_page(): void
    {
        $logo = media_item(setting('company.logo_id'));
        $this->assertSame('logo-argento-galben.jpg', $logo?->original_name);
        $this->assertNotSame((int) setting('company.logo_id'), (int) setting('company.logo_dark_id'));
        $this->get('/web/content/51127?unique=x&download=true')->assertStatus(301)->assertRedirect('/piese-si-aplicatii/papuci-de-reazem');
        $this->get('/website/info')->assertStatus(410);
        $this->get('/en/website/info')->assertStatus(410);
    }
}

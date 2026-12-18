<?php

namespace Tests\Feature;

use App\Support\Locales;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * FEPO Engineering Lab: pagina se randează pe server cu avizul „model demonstrativ”, lista de componente,
 * ghidul și glosarul (alternativa text pentru vizualizatorul 3D) și are rută pentru fiecare limbă configurată.
 */
class LabTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        \App\Models\Setting::flush(); // setările sunt ținute în cache; fiecare test pornește de la cele din baza de date
    }

    public function test_lab_page_renders_in_romanian_with_disclaimer_and_glossary(): void
    {
        $html = $this->get('/engineering-lab')->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="ro"', $html);
        $this->assertSame(1, preg_match_all('~<h1[\s>]~', $html));
        $this->assertStringContainsString('FEPO Engineering Lab', $html);
        // avizul: model demonstrativ, nu software de simulare validat, nu produs real
        $this->assertStringContainsString('Model demonstrativ', $html);
        $this->assertStringContainsString('Nu este un software de simulare inginerească validat', $html);
        $this->assertStringContainsString('nu reprezintă un produs FEPO real', $html);
        // glosarul, randat pe server
        foreach (['Ștanță', 'Matriță', 'Poanson', 'Placă activă', 'Elemente de ghidare', 'Componente de susținere', 'Material brut', 'Piesă rezultată'] as $term) {
            $this->assertStringContainsString('<dt>'.$term, $html, "termen lipsă din glosar: $term");
        }
        $this->assertStringContainsString('decupare, perforare, retezare', $html);
        $this->assertStringContainsString('îndoire, ambutisare, fasonare', $html);
        // scena și alternativa fără WebGL
        $this->assertStringContainsString('data-lab-stage', $html);
        $this->assertStringContainsString('die-poster.webp', $html);
        $this->assertStringContainsString('data-lab-part="guide_pillars"', $html);
    }

    public function test_lab_data_is_passed_to_js_as_nonced_json(): void
    {
        $html = $this->get('/engineering-lab')->assertOk()->getContent();
        $this->assertSame(1, preg_match('~<script type="application/json" id="lab-data" nonce="[^"]+">(.*?)</script>~s', $html, $m));
        $data = json_decode($m[1], true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('ro', $data['locale']);
        $this->assertCount(7, $data['phases']);
        $this->assertGreaterThanOrEqual(6, count($data['tour']));
        $this->assertLessThanOrEqual(8, count($data['tour']));
        foreach (['lower_shoe', 'die_plate', 'stock_guides', 'strip', 'guide_pillars', 'guide_bushings', 'stripper', 'springs', 'punches', 'punch_holder', 'upper_shoe', 'shank', 'part'] as $key) {
            $this->assertArrayHasKey($key, $data['components']);
            $this->assertCount(3, $data['components'][$key]['anchor']);
            $this->assertNotSame('', $data['components'][$key]['body']);
        }
    }

    public function test_content_has_both_languages_with_the_same_structure(): void
    {
        $all = require database_path('content/lab.php');
        $this->assertSame(array_keys($all['ro']['components']), array_keys($all['en']['components']));
        $this->assertCount(count($all['ro']['tour']), $all['en']['tour']);
        $this->assertCount(count($all['ro']['glossary']), $all['en']['glossary']);
        $this->assertSame(array_keys($all['ro']['ui']), array_keys($all['en']['ui']));
    }

    public function test_route_exists_for_each_configured_locale(): void
    {
        foreach (array_keys(config('fepo.locales')) as $code) {
            $name = Locales::routeName('lab', $code);
            $this->assertTrue(Route::has($name), "ruta lipsește: $name");
            $this->assertSame('engineering-lab', config("fepo.locales.$code.segments.lab"));
            $this->assertStringEndsWith(Locales::prefix($code).'/engineering-lab', route($name));
        }
    }

    public function test_english_page_renders_when_the_language_is_enabled(): void
    {
        \App\Models\Setting::put('locales.enabled', ['ro', 'en']);
        $html = $this->get('/en/engineering-lab')->assertOk()->getContent();
        $this->assertStringContainsString('Demonstration model', $html);
        $this->assertStringContainsString('not validated engineering simulation software', $html);
    }

    private function user(string $role): \App\Models\User
    {
        return \App\Models\User::where('email', $role.'@test.ro')->first() ?? \App\Models\User::forceCreate(['name' => 'U', 'email' => $role.'@test.ro', 'password' => bcrypt('x'), 'role' => $role, 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
    }

    private function admin(string $role = 'marketing'): static
    {
        return $this->actingAs($this->user($role))->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    /** Formularul din administrare, cu valorile curente și modificările date. */
    private function form(array $changes = []): array
    {
        $lab = \App\Support\LabContent::for('ro');
        $form = ['enabled' => '1', 'hero_animation' => '1', 'title' => $lab['title'], 'lead' => $lab['lead'], 'notice' => $lab['notice'], 'glossary' => $lab['glossary']];
        foreach ($lab['components'] as $key => $c) {
            $form['components'][$key] = ['title' => $c['title'], 'summary' => $c['summary'], 'body' => $c['body']];
        }
        foreach ($lab['phases'] as $ph) {
            $form['phases'][$ph['key']] = ['title' => $ph['title'], 'text' => $ph['text']];
        }

        return array_replace_recursive($form, $changes);
    }

    public function test_editor_can_edit_the_lab_texts_and_the_override_shows_on_the_public_page(): void
    {
        $this->admin()->get('/admin/engineering-lab')->assertOk()->assertSee('Revino la textele inițiale')->assertSee('Placă de desprindere');

        $form = $this->form([
            'title' => 'Laboratorul <b>FEPO</b>',
            'lead' => 'Introducere modificată din administrare.',
            'components' => ['stripper' => ['title' => 'Placă extractoare', 'body' => 'Descriere <script>alert(1)</script>modificată a plăcii.']],
            'phases' => ['cut' => ['title' => 'Tăiere', 'text' => 'Text de fază modificat.']],
        ]);
        $form['glossary'] = [
            ['term' => 'Ștanță', 'text' => 'Definiție nouă pentru ștanță.'],
            ['term' => 'Pas', 'text' => 'Distanța cu care avansează banda la fiecare cursă.'],
            ['term' => 'Rând incomplet', 'text' => ''],
        ];
        $this->admin()->put('/admin/engineering-lab', $form)->assertRedirect(route('admin.lab.edit'))->assertSessionHasNoErrors();

        $stored = \App\Models\Setting::get('lab.content.ro');
        $this->assertSame('Laboratorul FEPO', $stored['title']);
        $this->assertSame(['stripper'], array_keys($stored['components']), 'se păstrează doar diferențele');
        $this->assertArrayNotHasKey('notice', $stored);
        $this->assertCount(2, $stored['glossary']);
        $log = \App\Models\AuditLog::where('action', 'lab.actualizare')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertContains('lab.content.ro', $log->data['chei']);

        $html = $this->get('/engineering-lab')->assertOk()->getContent();
        $this->assertStringContainsString('Laboratorul FEPO</h1>', $html);
        $this->assertStringContainsString('Introducere modificată din administrare.', $html);
        $this->assertStringContainsString('Placă extractoare', $html);
        $this->assertStringContainsString('Descriere alert(1)modificată a plăcii.', $html);
        $this->assertStringNotContainsString('<script>alert(1)', $html);
        $this->assertStringContainsString('<dt>Pas</dt>', $html);
        $this->assertStringNotContainsString('<dt>Matriță', $html);
        $this->assertStringNotContainsString('Rând incomplet', $html);
        $this->assertStringContainsString('Model demonstrativ', $html);
        // aceleași texte ajung și în datele pentru JS; geometria rămâne cea din fișier
        preg_match('~id="lab-data" nonce="[^"]+">(.*?)</script>~s', $html, $m);
        $data = json_decode($m[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('Placă extractoare', $data['components']['stripper']['title']);
        $this->assertCount(3, $data['components']['stripper']['anchor']);
        $this->assertSame('Tăiere', $data['phases'][3]['title']);
    }

    public function test_lab_admin_is_forbidden_without_the_content_permission(): void
    {
        $this->admin('viewer')->get('/admin/engineering-lab')->assertForbidden();
        $this->put('/admin/engineering-lab', $this->form(['title' => 'Nu']))->assertForbidden();
        $this->post('/admin/engineering-lab/reseteaza')->assertForbidden();
        $this->assertNull(\App\Models\Setting::get('lab.content.ro'));
        auth()->logout();
        $this->flushSession();
        $this->put('/admin/engineering-lab', $this->form(['title' => 'Nu']))->assertRedirect(route('admin.login'));
    }

    public function test_reset_restores_the_initial_texts(): void
    {
        $this->admin()->put('/admin/engineering-lab', $this->form(['lead' => 'Alt text de introducere.']))->assertSessionHasNoErrors();
        $this->assertStringContainsString('Alt text de introducere.', $this->get('/engineering-lab')->getContent());

        $this->post('/admin/engineering-lab/reseteaza')->assertRedirect(route('admin.lab.edit'));
        $this->assertNull(\App\Models\Setting::get('lab.content.ro'));
        $this->assertNotNull(\App\Models\AuditLog::where('action', 'lab.resetare')->first());
        $html = $this->get('/engineering-lab')->getContent();
        $this->assertStringNotContainsString('Alt text de introducere.', $html);
        $this->assertStringContainsString('Un model 3D interactiv care arată, pas cu pas', $html);
    }

    public function test_the_disclaimer_cannot_be_removed_and_lengths_are_validated(): void
    {
        $this->admin()->put('/admin/engineering-lab', $this->form(['notice' => '   ', 'title' => '']))->assertSessionHasNoErrors();
        $html = $this->get('/engineering-lab')->assertOk()->getContent();
        $this->assertStringContainsString('Nu este un software de simulare inginerească validat', $html);
        $this->assertStringContainsString('FEPO Engineering Lab</h1>', $html);

        // un aviz modificat se afișează, dar tot sub titlul fix „Model demonstrativ”
        $this->put('/admin/engineering-lab', $this->form(['notice' => 'Model ilustrativ, simplificat, folosit doar pentru explicații.']))->assertSessionHasNoErrors();
        $html = $this->get('/engineering-lab')->getContent();
        $this->assertStringContainsString('<strong>Model demonstrativ.</strong> Model ilustrativ, simplificat', $html);

        $this->put('/admin/engineering-lab', $this->form(['title' => str_repeat('a', 121)]))->assertSessionHasErrors('title');
        $this->put('/admin/engineering-lab', $this->form(['components' => ['punches' => ['body' => str_repeat('a', 1201)]]]))->assertSessionHasErrors('components.punches.body');
    }

    public function test_lab_and_hero_animation_can_be_switched_off_from_admin(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('data-hero-phases', $home);
        $this->assertStringNotContainsString('data-hero-static', $home);

        $this->admin()->put('/admin/engineering-lab', $this->form(['hero_animation' => '0']))->assertSessionHasNoErrors();
        $this->assertFalse(setting('hero.animation_enabled'));
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('~<section class="hero on-dark"[^>]*data-hero-static~', $home);
        $this->assertMatchesRegularExpression('~<div class="hero-die"[^>]*data-hero-manual~', $home, 'scena 3D nu se montează');
        $this->assertStringNotContainsString('data-hero-phases', $home);
        $this->assertStringContainsString('die-poster.webp', $home);
        $this->assertStringContainsString('Model demonstrativ', $home);
        $this->get('/engineering-lab')->assertOk(); // laboratorul rămâne activ

        $this->put('/admin/engineering-lab', $this->form(['enabled' => '0', 'hero_animation' => '1']))->assertSessionHasNoErrors();
        $this->get('/engineering-lab')->assertNotFound();
        $this->assertStringNotContainsString('engineering-lab', $this->get('/sitemap.xml')->getContent());
    }
}

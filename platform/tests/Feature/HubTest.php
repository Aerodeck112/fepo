<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Company;
use App\Models\MailOutbox;
use App\Models\MenuItem;
use App\Models\QuoteRequest;
use App\Models\RfqRoute;
use App\Models\Setting;
use App\Models\Technology;
use App\Models\User;
use App\Support\Locales;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Scenariile de predare din brief (§10) și regulile hub-ului: 7 limbi, rutare, idempotență, registrul afirmațiilor.
 */
class HubTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function token(): string
    {
        return Crypt::encryptString((string) (time() - 10));
    }

    private function user(string $role, ?array $scope = null, string $email = 'u@test.ro'): User
    {
        return User::forceCreate(['name' => ucfirst($role).' Test', 'email' => $email, 'password' => bcrypt('x'), 'role' => $role, 'is_active' => true,
            'company_scope' => $scope, 'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
    }

    private function admin(User $u): self
    {
        return $this->actingAs($u)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    private function step(string $name = 'consola.step'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "ISO-10303-21;\nHEADER;\nFILE_DESCRIPTION(('consola'),'2;1');\nENDSEC;\nDATA;\nENDSEC;\nEND-ISO-10303-21;\n");
    }

    private function rfq(array $over = [], array $files = []): array
    {
        return array_merge([
            '_t' => $this->token(), '_idem' => (string) Str::uuid(), 'entry' => 'desen',
            'name' => 'Anna Huber', 'company' => 'Huber Metall GmbH', 'email' => 'anna@huber.example',
            'description' => 'Halter aus DC01, 2 mm, mit zwei Bohrungen und einer 90°-Biegung.', 'privacy' => '1',
        ], $over) + ($files ? ['files' => $files] : []);
    }

    public function test_every_language_has_home_quote_contact_legal_and_technology_with_hreflang(): void
    {
        $stamping = Technology::byProcess('stantare_progresiva');
        $this->assertCount(7, Locales::enabled());
        foreach (Locales::enabled() as $loc) {
            $home = $this->get(Locales::prefix($loc) ?: '/')->assertOk();
            $this->assertStringContainsString('<html lang="'.$loc.'"', $home->getContent());
            foreach (['solicita-oferta', 'contact', 'politica-de-confidentialitate', 'politica-cookies'] as $key) {
                $this->get(page_url($key, $loc))->assertOk();
            }
            $html = $this->get($stamping->url($loc))->assertOk()->getContent();
            $this->assertSame(7, substr_count($html, 'rel="alternate" hreflang="') - 1, "hreflang pe pagina de ștanțare ($loc)"); // + x-default
            $this->assertStringContainsString('hreflang="x-default"', $html);
            $this->assertStringContainsString(e($stamping->tr('title', $loc)), $html);
        }
    }

    public function test_every_menu_link_of_every_language_opens_a_page(): void
    {
        foreach (MenuItem::where('is_visible', true)->get() as $m) {
            $this->get($m->url)->assertOk();
        }
    }

    public function test_no_silent_fallback_for_untranslated_technology(): void
    {
        $t = Technology::byProcess('stantare_progresiva');
        $i18n = $t->i18n;
        unset($i18n['it']);
        $t->forceFill(['i18n' => $i18n])->save();
        $this->get('/it/tecnologie/tranciatura-progressiva')->assertNotFound();
        $this->get('/tehnologii/stantare-progresiva')->assertOk()->assertDontSee('rel="alternate" hreflang="it"', false);
    }

    /** Brief: un cumpărător din Austria scrie în germană, livrează în Ungaria, trimite STEP; cererea se creează o singură dată. */
    public function test_austrian_buyer_in_german_delivering_to_hungary_with_step_file_creates_one_request(): void
    {
        $engineer = $this->user('engineer', [Company::where('key', 'grup-simex')->value('id')], 'inginer@test.ro');
        RfqRoute::where('technology_id', Technology::byProcess('stantare_progresiva')->id)->update(['user_id' => $engineer->id]);

        $form = $this->get('/de/angebot-anfordern?proces=stantare_progresiva&intrare=desen')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<option value="stantare_progresiva" selected/', $form);
        $this->assertMatchesRegularExpression('/name="entry" value="desen" required checked/', $form);

        $payload = $this->rfq(['_locale' => 'de', 'process' => 'stantare_progresiva', 'delivery_country' => 'HU', 'annual_volume' => '50.000 Stk./Jahr', 'thickness' => '2 mm'], [$this->step()]);
        $first = $this->post('/solicita-oferta', $payload);
        $first->assertRedirect(lroute('quote.sent', [], 'de'));
        // reîncărcare / dublu clic: același formular, aceeași cheie
        $payload['files'] = [$this->step()];
        $second = $this->post('/solicita-oferta', $payload);
        $second->assertRedirect(lroute('quote.sent', [], 'de'));

        $this->assertSame(1, QuoteRequest::count());
        $q = QuoteRequest::with('files', 'owner', 'companies')->first();
        $this->assertSame('de', $q->locale);
        $this->assertSame('HU', $q->delivery_country);
        $this->assertSame('grup-simex', $q->owner->key);
        $this->assertSame($engineer->id, $q->assignee_id);
        $this->assertNotNull($q->assigned_at);
        $this->assertCount(1, $q->files);
        $this->assertStringEndsWith('.step', $q->files->first()->path);
        $this->assertSame(1, MailOutbox::where('template', 'client_confirmation')->count());
        $confirm = MailOutbox::where('template', 'client_confirmation')->first();
        $this->assertStringStartsWith('Wir haben Ihre Angebotsanfrage erhalten', $confirm->subject);
        $this->assertTrue(MailOutbox::where('template', 'team_new_quote')->where('to_email', 'inginer@test.ro')->exists());
        $this->get(lroute('quote.sent', [], 'de'))->assertOk()->assertSee($q->reference);
        $this->assertTrue($q->events()->where('type', 'atribuita')->exists());

        // inginerul companiei vede cererea; un utilizator limitat la ELGAROM nu o vede
        $this->admin($engineer)->get('/admin/cereri/'.$q->id)->assertOk()->assertSee($q->reference);
        $zinc = $this->user('sales', [Company::where('key', 'elgarom')->value('id')], 'zinc@test.ro');
        $this->admin($zinc)->get('/admin/cereri/'.$q->id)->assertNotFound();
        $this->admin($zinc)->get('/admin/cereri')->assertOk()->assertDontSee($q->reference);
    }

    /** Brief: un client francez care cere doar zincare ajunge la ELGAROM. */
    public function test_french_zinc_only_request_goes_to_elgarom(): void
    {
        $this->post('/solicita-oferta', $this->rfq([
            '_locale' => 'fr', 'name' => 'Claire Martin', 'email' => 'claire@exemple.fr', 'part_type' => 'piese_de_zincat', 'process' => 'nu_stiu',
            'delivery_country' => 'FR', 'description' => 'Pièces existantes en acier, uniquement zingage électrolytique, 2 000 pièces.',
        ]))->assertRedirect(lroute('quote.sent', [], 'fr'));
        $q = QuoteRequest::firstOrFail();
        $this->assertSame('zincare_electrolitica', $q->process);
        $this->assertSame('elgarom', $q->owner->key);
        // decizia beneficiarului: toate cererile ajung pe adresa comună, o singură dată
        $this->assertSame(['contact@argentometal.ro'], MailOutbox::where('template', 'team_new_quote')->pluck('to_email')->all());
        $this->assertStringStartsWith('Nous avons bien reçu', MailOutbox::where('template', 'client_confirmation')->value('subject'));
    }

    public function test_stamped_part_with_zinc_finish_involves_elgarom_without_changing_the_owner(): void
    {
        $this->post('/solicita-oferta', $this->rfq(['process' => 'stantare_progresiva', 'finish' => 'zincare_electrolitica']))->assertRedirect();
        $q = QuoteRequest::with('companies')->firstOrFail();
        $this->assertSame('grup-simex', $q->owner->key);
        $roles = $q->companies->mapWithKeys(fn ($c) => [$c->key => $c->pivot->role])->all();
        ksort($roles);
        // FEPO proiectează și produce ștanța, ELGAROM zincuiește: ambele sunt implicate
        $this->assertSame(['elgarom' => 'implicat', 'fepo' => 'implicat', 'grup-simex' => 'principal'], $roles);
        $this->assertSame(['contact@argentometal.ro'], MailOutbox::where('template', 'team_new_quote')->pluck('to_email')->all());
        // ELGAROM vede cererea în CRM
        $zinc = $this->user('sales', [Company::where('key', 'elgarom')->value('id')], 'zinc@test.ro');
        $this->admin($zinc)->get('/admin/cereri/'.$q->id)->assertOk();
    }

    public function test_more_specific_route_wins(): void
    {
        $t = Technology::byProcess('stantare_progresiva');
        $fepo = Company::where('key', 'fepo')->first();
        RfqRoute::create(['technology_id' => $t->id, 'delivery_country' => 'DE', 'company_id' => $fepo->id, 'notify_email' => 'de@test.ro', 'priority' => 100]);
        $this->post('/solicita-oferta', $this->rfq(['process' => 'stantare_progresiva', 'delivery_country' => 'DE']));
        $this->post('/solicita-oferta', $this->rfq(['process' => 'stantare_progresiva', 'delivery_country' => 'HU', 'email' => 'b@huber.example']));
        $this->post('/solicita-oferta', $this->rfq(['process' => 'nu_stiu', 'email' => 'c@huber.example']));
        $keys = QuoteRequest::orderBy('id')->with('owner')->get()->map(fn ($q) => $q->owner->key)->all();
        $this->assertSame(['fepo', 'grup-simex', 'grup-simex'], $keys);
        $this->assertTrue(QuoteRequest::latest('id')->first()->needs_recommendation);
    }

    public function test_entry_is_required_and_messages_follow_the_page_language(): void
    {
        $this->post('/solicita-oferta', $this->rfq(['_locale' => 'de', 'entry' => '', 'description' => '']))
            ->assertSessionHasErrors(['entry', 'description'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count());
        $errors = session('errors')->getBag('oferta');
        $this->assertNotSame('Alegeți dacă aveți un desen sau aveți nevoie de proiectare.', $errors->first('entry'));
    }

    public function test_claims_lifecycle_controls_what_is_published(): void
    {
        $url = Technology::byProcess('stantare_progresiva')->url('ro');
        // decizia beneficiarului: toate afirmațiile existente pornesc aprobate și sunt publice;
        // excepție: CE, ETA și testul de coroziune din catalogul vechi de papuci, care cer documente
        $this->assertSame(['produs.papuci.ce', 'produs.papuci.eta', 'produs.papuci.test-coroziune'],
            Claim::where('status', '!=', 'aprobat')->orderBy('key')->pluck('key')->all());
        $this->get($url)->assertOk()->assertSee('63–315')->assertSee('Industria auto')->assertDontSee('de validat');
        $this->get('/')->assertSee('1950 × 1000 × 450');

        // o afirmație trecută înapoi pe „nevalidat” dispare de pe site
        $c = Claim::where('key', 'stantare.prese')->first();
        $c->update(['status' => 'nevalidat']);
        $this->get($url)->assertDontSee('63–315');

        // previzualizarea de staging o arată, marcată „de validat”; în producție previzualizarea este ignorată
        Setting::put('claims.preview', true);
        $this->get($url)->assertSee('63–315')->assertSee('de validat');
        $this->app['env'] = 'production';
        $this->get($url)->assertDontSee('63–315');
        $this->app['env'] = 'testing';
        Setting::put('claims.preview', false);

        // reaprobarea reține cine și când
        $admin = $this->user('admin');
        $this->actingAs($admin);
        $c->update(['status' => 'aprobat', 'review_due_at' => now()->addMonths(6)->toDateString()]);
        $this->assertSame($admin->id, $c->fresh()->approved_by);
        $this->assertNotNull($c->fresh()->approved_at);
        $this->get($url)->assertSee('63–315')->assertDontSee('de validat');

        // revizia expirată retrage valoarea
        $c->update(['review_due_at' => now()->subDay()->toDateString()]);
        $this->get($url)->assertDontSee('63–315');
    }

    public function test_all_technology_pages_and_legal_pages_exist_in_every_language(): void
    {
        foreach (array_keys(Locales::all()) as $loc) {
            foreach (Technology::orderBy('sort')->get() as $t) {
                $this->assertTrue($t->is_published);
                $this->get($t->url($loc))->assertOk()->assertSee($t->tr('title', $loc), false);
            }
            foreach (['politica-de-confidentialitate', 'politica-cookies'] as $key) {
                $page = \App\Models\Page::where('translation_key', $key)->where('locale', $loc)->firstOrFail();
                $this->get(Locales::prefix($loc).'/'.$page->slug)->assertOk()
                    ->assertSee('GRUP SIMEX SRL')->assertSee('RO14953210')->assertSee('J26/846/2002')
                    ->assertDontSee('{{')->assertDontSee('Ciornă')->assertDontSee('Draft');
            }
        }
        $this->get('/zincare-electrolitica')->assertRedirect(Technology::byProcess('zincare_electrolitica')->url('ro'));
    }

    /** Brief: pe mobil, fără animații și fără JavaScript, conținutul demonstrației rămâne complet. */
    public function test_demo_is_complete_without_javascript(): void
    {
        $t = Technology::byProcess('stantare_progresiva');
        foreach (['ro', 'de', 'bg'] as $loc) {
            $html = $this->get($t->url($loc))->assertOk()->getContent();
            $this->assertStringContainsString('data-demo-tabs hidden', $html); // filele apar doar cu JavaScript
            foreach ($t->trData('demo', $loc)['stages'] as $stage) {
                $this->assertStringContainsString(e($stage['title']), $html);
                $this->assertStringContainsString(e($stage['sees']), $html);
                $this->assertStringContainsString(e($stage['learns']), $html);
            }
            $this->assertStringNotContainsString('autoplay', $html);
        }
    }

    public function test_engineer_can_validate_claims_and_marketing_cannot(): void
    {
        $this->admin($this->user('engineer', null, 'e@test.ro'))->get('/admin/continut/claims')->assertOk()->assertSee('stantare.prese');
        $this->admin($this->user('marketing', null, 'm@test.ro'))->get('/admin/continut/claims')->assertForbidden();
        $this->admin($this->user('sales', null, 's@test.ro'))->get('/admin/continut/rfq_routes')->assertOk();
    }

    public function test_footer_credit_and_server_files_kept_by_updates(): void
    {
        foreach (['/', '/de', '/hu/kapcsolat', '/bg'] as $u) {
            $this->get($u)->assertSee('POWERED BY VITIM');
        }
        $this->assertTrue(\App\Services\Updates\Installer::isProtected('.htaccess'));
        $this->assertFalse(\App\Services\Updates\Installer::isProtected('public/index.php'));
    }

    public function test_public_texts_do_not_use_the_old_brand(): void
    {
        foreach (Locales::enabled() as $loc) {
            foreach ([Locales::prefix($loc) ?: '/', page_url('solicita-oferta', $loc), Technology::byProcess('stantare_progresiva')->url($loc)] as $u) {
                $this->get($u)->assertDontSee('Argento Metal')->assertDontSee('ARGENTO METAL');
            }
        }
    }

    public function test_pages_without_photos_show_labelled_illustrations_in_every_language(): void
    {
        foreach (array_keys(Locales::all()) as $loc) {
            app()->setLocale($loc);
            $cnc = Technology::where('key', 'prelucrari-cnc')->first()->url($loc);
            $edm = Technology::where('key', 'electroeroziune')->first()->url($loc);
            $this->get($cnc)->assertOk()
                ->assertSee('illus--cnc-mill', false)
                ->assertSee('role="img" aria-label="'.e(__('Ilustrație: frezare CNC – freza parcurge buzunarul piesei după traiectoria programată')).'"', false);
            $this->get($edm)->assertOk()
                ->assertSee('illus--edm-sinker', false)
                ->assertSee('aria-label="'.e(__('Ilustrație: electroeroziune cu electrod – electrodul pătrunde în piesă, în lichid dielectric')).'"', false);
        }
        app()->setLocale('ro');
    }

    public function test_motion_is_progressive_and_can_be_switched_off_from_admin(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('data-reveal', $html);
        $this->assertStringNotContainsString('reveal-on', $html);
        $this->assertStringContainsString('<html lang="ro" class="no-js">', $html);

        Setting::put('motion.enabled', false);
        $this->get('/')->assertOk()->assertSee('class="no-js motion-reduce motion-off"', false);
    }

    /** Decizia beneficiarului: în conținutul paginilor publice scrie ARGENTO GROUP; companiile apar doar în secțiunea despre grup. */
    public function test_public_pages_speak_as_argento_group(): void
    {
        foreach (array_keys(Locales::all()) as $loc) {
            $urls = [page_url('solicita-oferta', $loc)];
            foreach (Technology::where('is_published', true)->get() as $t) {
                $urls[] = $t->url($loc);
            }
            foreach ($urls as $u) {
                $html = $this->get($u)->assertOk()->getContent();
                preg_match('~<main[^>]*>(.*)</main>~s', $html, $m);
                $this->assertDoesNotMatchRegularExpression('~Grup Simex|GRUP SIMEX|FEPO|ELGAROM|Elgarom~', $m[1] ?? '', $u);
                $this->assertStringContainsString('ARGENTO GROUP', $html, $u);
            }
        }
        // textele alternative ale pozelor sunt traduse
        $this->get(Technology::where('key', 'zincare-electrolitica')->first()->url('de'))
            ->assertSee('alt="Chemielabor der Verzinkungslinie"', false)
            ->assertDontSee('alt="Laboratorul chimic', false);
    }
}

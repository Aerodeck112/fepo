<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\ContactRule;
use App\Models\MailOutbox;
use App\Models\Prospect;
use App\Models\ProspectContact;
use App\Models\ProspectSearch;
use App\Models\Setting;
use App\Models\Suppression;
use App\Models\User;
use App\Services\Mail\Outbox;
use App\Services\Prospecting\Engine;
use App\Services\Prospecting\Fetcher;
use App\Services\Prospecting\HostGuard;
use App\Services\Prospecting\Outreach;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Brief §8 și scenariul 4 din §9: căutare, dovezi, contacte cu sursă, reguli pe țară, excludere, simulare. */
class ProspectingTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const HOME = <<<'HTML'
<html lang="de"><head><title>Muster Blechtechnik GmbH – Präzision aus Stahl</title></head><body>
<h1>Präzisions-Stanzteile und Halterungen für Schaltschränke</h1>
<p>Wir entwickeln Gehäuse und Montagesysteme für die Elektrotechnik. Unsere Baugruppen enthalten Stanzteile aus DC01, galvanisch verzinkt.</p>
<a href="/kontakt">Kontakt</a> <a href="/intern/einkauf">Einkauf intern</a> <a href="https://www.facebook.com/muster">Facebook</a>
</body></html>
HTML;

    private const CONTACT = <<<'HTML'
<html lang="de"><head><title>Kontakt – Muster Blechtechnik</title></head><body>
<p>Einkauf: <a href="mailto:einkauf@muster-blech.de">einkauf@muster-blech.de</a>. Zentrale: info (at) muster-blech.de</p>
<p>Unser Partner für Logistik: dispo@spedition-partner.de</p>
<form><input type="email" name="e"><textarea name="m"></textarea></form>
</body></html>
HTML;

    private const SECOND = <<<'HTML'
<html lang="de"><head><title>Beispiel Gehäusebau AG</title></head><body>
<p>Stahlblechgehäuse für Lüftung und Heizung. Ausschreibung vom 15.11.2026: wir suchen Lieferanten für Stanzteile.</p>
<p>Einkauf: einkauf@beispiel-gehaeuse.de</p></body></html>
HTML;

    protected function setUp(): void
    {
        parent::setUp();
        // DNS-ul real nu se folosește în teste: domeniile de test se rezolvă la o adresă publică.
        $this->app->bind(HostGuard::class, fn () => new class extends HostGuard
        {
            protected function resolve(string $host): array
            {
                return str_ends_with($host, 'intern.example') ? ['10.0.0.5'] : ['93.184.216.34'];
            }
        });
        Http::fake(function (Request $r) {
            $u = parse_url($r->url());
            $path = $u['path'] ?? '/';
            $html = ['Content-Type' => 'text/html; charset=utf-8'];

            return match ([$u['host'], $path]) {
                ['www.muster-blech.de', '/robots.txt'] => Http::response("User-agent: *\nDisallow: /intern\n", 200, ['Content-Type' => 'text/plain']),
                ['www.muster-blech.de', '/'] => Http::response(self::HOME, 200, $html),
                ['www.muster-blech.de', '/kontakt'] => Http::response(self::CONTACT, 200, $html),
                ['www.muster-blech.de', '/intern/einkauf'] => Http::response('<p>einkauf-geheim@muster-blech.de Stanzteile</p>', 200, $html),
                ['www.beispiel-gehaeuse.de', '/'] => Http::response(self::SECOND, 200, $html),
                default => Http::response('', 404),
            };
        });
    }

    private function user(string $role, string $email): User
    {
        return User::forceCreate(['name' => ucfirst($role).' Test', 'email' => $email, 'password' => bcrypt('x'), 'role' => $role, 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
    }

    private function as(User $u): self
    {
        return $this->actingAs($u)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    private function search(User $sales): ProspectSearch
    {
        $this->as($sales)->post(route('admin.prospects.searches.store'), [
            'name' => 'Furnizori DE', 'countries' => 'de', 'industries' => ['echipamente_electrice'], 'processes' => ['stantare_progresiva'],
            'provider' => 'urls', 'seed_urls' => "https://www.muster-blech.de\nhttps://www.beispiel-gehaeuse.de/produkte\nnu-este-url", 'max_results' => 10,
        ])->assertSessionHasNoErrors();
        $s = ProspectSearch::firstOrFail();
        app(Engine::class)->process();

        return $s->refresh();
    }

    public function test_search_collects_evidence_and_published_contacts_with_their_source(): void
    {
        $s = $this->search($this->user('sales', 'sales@argento.test'));

        $this->assertSame('gata', $s->status);
        $this->assertSame(2, $s->processed);
        $this->assertSame(2, $s->found);

        $p = Prospect::where('domain', 'muster-blech.de')->firstOrFail();
        $this->assertSame('DE', $p->country);
        $this->assertSame('de', $p->language);
        $this->assertSame('echipamente_electrice', $p->industry);
        $this->assertSame('Muster Blechtechnik GmbH', $p->name);
        $processes = $p->evidence->pluck('process')->unique()->sort()->values()->all();
        $this->assertSame(['stantare_progresiva', 'zincare_electrolitica'], $processes, 'doar ce apare pe pagină: „Gehäuse” singur nu e o dovadă de carcasă din tablă');
        $this->assertTrue($p->evidence->every(fn ($e) => $e->kind === 'ipoteza'), 'fără anunț datat, o dovadă este doar ipoteză');
        $this->assertStringContainsString('Stanzteile', $p->evidence->firstWhere('process', 'stantare_progresiva')->excerpt);

        // Doar adresele de pe domeniul firmei, fiecare cu pagina exactă de pe care a fost luată.
        $emails = ProspectContact::where('prospect_id', $p->id)->whereNotNull('email')->pluck('email')->sort()->values()->all();
        $this->assertSame(['einkauf@muster-blech.de', 'info@muster-blech.de'], $emails);
        $einkauf = ProspectContact::where('email', 'einkauf@muster-blech.de')->first();
        $this->assertSame(['departament', 'achizitii'], [$einkauf->contact_type, $einkauf->department]);
        $this->assertSame('https://www.muster-blech.de/kontakt', $einkauf->source_url);
        $this->assertSame('general', ProspectContact::where('email', 'info@muster-blech.de')->value('contact_type'));
        $this->assertDatabaseMissing('prospect_contacts', ['email' => 'dispo@spedition-partner.de']);
        $this->assertDatabaseMissing('prospect_contacts', ['email' => 'einkauf-geheim@muster-blech.de']); // robots.txt: /intern interzis
        $this->assertDatabaseHas('prospect_contacts', ['prospect_id' => $p->id, 'channel' => 'formular', 'url' => 'https://www.muster-blech.de/kontakt']);
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), '/intern/'));
        Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'facebook.com'));

        // Scor explicabil.
        $this->assertGreaterThanOrEqual(70, $p->score);
        $reasons = implode("\n", $p->score_reasons);
        $this->assertStringContainsString('Ștanțare progresivă', $reasons);
        $this->assertStringContainsString('+15 industrie', $reasons);
        $this->assertStringContainsString('+10 piață: DE', $reasons);
        $this->assertStringContainsString('+15 adresă de departament', $reasons);

        // Cerere activă doar cu anunț explicit și datat.
        $q = Prospect::where('domain', 'beispiel-gehaeuse.de')->firstOrFail();
        $active = $q->evidence->firstWhere('kind', 'cerere_activa');
        $this->assertNotNull($active);
        $this->assertSame('2026-11-15', $active->published_at->format('Y-m-d'));

        // O nouă rulare nu dublează firmele sau adresele.
        $s2 = ProspectSearch::create(['name' => 'Din nou', 'countries' => ['DE'], 'provider' => 'urls', 'seed_urls' => 'https://www.muster-blech.de', 'max_results' => 5]);
        app(Engine::class)->step($s2, 5);
        $this->assertSame(1, Prospect::where('domain', 'muster-blech.de')->count());
        $this->assertSame(1, ProspectContact::where('email', 'einkauf@muster-blech.de')->count());

        $this->as(User::where('email', 'sales@argento.test')->first())->get(route('admin.prospects.show', $p))->assertOk()
            ->assertSee('einkauf@muster-blech.de')->assertSee('https://www.muster-blech.de/kontakt')->assertSee('Ipoteză');
    }

    public function test_campaign_in_german_rechecks_eligibility_excludes_opposition_and_only_simulates(): void
    {
        $admin = $this->user('admin', 'admin@argento.test');
        $sales = $this->user('sales', 'sales@argento.test');
        $this->search($sales);
        $muster = Prospect::where('domain', 'muster-blech.de')->first();
        $beispiel = Prospect::where('domain', 'beispiel-gehaeuse.de')->first();

        // Operatorul nu poate revizui regulile de contact; administratorul da.
        $this->as($sales)->post(route('admin.prospects.rules.store'), ['country' => 'DE', 'recipient_type' => 'departament', 'allowed' => 1, 'basis' => 'Temei documentat pentru teste: adrese de departament publicate.', 'min_days_between' => 180, 'is_active' => 1])->assertForbidden();
        $this->as($admin)->post(route('admin.prospects.rules.store'), ['country' => 'de', 'recipient_type' => 'departament', 'allowed' => 1, 'basis' => 'Temei documentat pentru teste: adrese de departament publicate.', 'min_days_between' => 180, 'is_active' => 1])->assertSessionHasNoErrors();
        $rule = ContactRule::first();
        $this->assertSame([true, true, $admin->id], [$rule->allowed, $rule->is_active, $rule->reviewed_by]);

        $this->as($sales)->post(route('admin.campaigns.store'), ['name' => 'DE Stanzteile', 'country' => 'de', 'language' => 'de', 'process' => 'stantare_progresiva',
            'sender_name' => 'Vânzări ARGENTO GROUP', 'sender_email' => 'contact@argentometal.ro', 'daily_cap' => 10])->assertRedirect();
        $c = Campaign::firstOrFail();
        $this->as($sales)->post(route('admin.campaigns.add', $c), ['prospects' => [$muster->id, $beispiel->id]])->assertRedirect();

        $msgs = CampaignMessage::orderBy('id')->get();
        $this->assertCount(2, $msgs);
        $m1 = $msgs->firstWhere('prospect_id', $muster->id);
        $m2 = $msgs->firstWhere('prospect_id', $beispiel->id);
        $this->assertSame('einkauf@muster-blech.de', $m1->contact->email, 'adresa de departament are prioritate față de info@');
        $this->assertSame(['de', 'ciorna', 'sablon'], [$m1->language, $m1->status, $m1->drafted_by]);
        $this->assertStringContainsString('www.muster-blech.de', $m1->body);
        $this->assertStringContainsString('https://www.muster-blech.de/kontakt', $m1->body, 'mesajul spune de unde avem adresa');
        $this->assertStringContainsString(':optout', $m1->body);
        $this->assertStringContainsString("Vânzări ARGENTO GROUP\nARGENTO GROUP · ", $m1->body);
        $this->assertDoesNotMatchRegularExpression('/:(sender|site|url|observed|capability|tech_url|email|source)\b/', $m1->body, 'niciun marcaj neînlocuit');
        $this->assertStringContainsString('Produkte wie „Stanzteil“', $m1->body);
        $this->assertMatchesRegularExpression('~Details: https?://\S+/de/technologien/~', $m1->body, 'linkul din email este absolut');
        $this->assertStringNotContainsString('Argento Metal', $m1->body);
        $this->assertSame('cerere_activa', $m2->evidence->kind, 'cererea activă are prioritate');

        // Mesajul neaprobat nu se poate programa; după aprobare se programează.
        $this->as($sales)->post(route('admin.campaigns.message.approve', [$c, $m1]))->assertRedirect();
        $this->as($sales)->post(route('admin.campaigns.message.approve', [$c, $m2]))->assertRedirect();
        $this->as($sales)->post(route('admin.campaigns.schedule', $c), ['at' => now()->subMinute()->toDateTimeString()])->assertSessionHasNoErrors();
        $this->assertSame(2, CampaignMessage::where('status', 'programat')->count());

        // Campania neaprobată: nimic nu pleacă, mesajele așteaptă.
        $this->assertSame(['trimis' => 0, 'simulat' => 0, 'exclus' => 0], app(Outreach::class)->process());
        $this->as($sales)->post(route('admin.campaigns.approve', $c))->assertForbidden();
        $this->as($admin)->post(route('admin.campaigns.approve', $c))->assertRedirect();

        // Opoziție exprimată după programare: verificarea de dinainte de trimitere o prinde.
        Suppression::create(['email' => 'einkauf@muster-blech.de', 'reason' => 'opozitie']);

        $n = app(Outreach::class)->process();
        $this->assertSame(['trimis' => 0, 'simulat' => 1, 'exclus' => 1], $n);
        $m1->refresh();
        $m2->refresh();
        $this->assertSame('exclus', $m1->status);
        $this->assertStringContainsString('lista de excludere (Opoziție)', $m1->result);
        $this->assertSame('simulat', $m2->status);
        $this->assertStringContainsString('einkauf@beispiel-gehaeuse.de', $m2->result);
        $this->assertSame(0, MailOutbox::where('template', 'outreach')->count(), 'în simulare nu intră nimic în coada de email');
        $this->assertDatabaseHas('prospect_events', ['prospect_id' => $muster->id, 'type' => 'campanie']);

        // Plafonul pe domeniu: un al doilea mesaj către același domeniu în intervalul regulii este exclus.
        $c2 = Campaign::create(['name' => 'Din nou', 'country' => 'DE', 'language' => 'de', 'sender_name' => 'x', 'sender_email' => 'contact@argentometal.ro', 'status' => 'aprobata', 'daily_cap' => 5]);
        $again = CampaignMessage::create(['campaign_id' => $c2->id, 'prospect_id' => $beispiel->id, 'contact_id' => $m2->contact_id, 'subject' => 's', 'body' => 'b :optout', 'language' => 'de',
            'status' => 'programat', 'scheduled_at' => now()->subMinute(), 'approved_by' => $sales->id, 'approved_at' => now()]);
        app(Outreach::class)->dispatch($again->id);
        $this->assertStringContainsString('plafon de frecvență', $again->refresh()->result);

        // Fără regulă pentru tipul de adresă: exclus, chiar dacă totul e aprobat.
        $info = ProspectContact::where('email', 'info@muster-blech.de')->first();
        $gen = CampaignMessage::create(['campaign_id' => $c2->id, 'prospect_id' => $muster->id, 'contact_id' => $info->id, 'subject' => 's', 'body' => 'b :optout', 'language' => 'de',
            'status' => 'programat', 'scheduled_at' => now()->subMinute(), 'approved_by' => $sales->id, 'approved_at' => now()]);
        app(Outreach::class)->dispatch($gen->id);
        $this->assertStringContainsString('nu există o regulă de contact activă', $gen->refresh()->result);

        $this->as($sales)->get(route('admin.campaigns.show', $c))->assertOk()->assertSee('Simulat')->assertSee('Opoziție');
    }

    public function test_real_sending_needs_production_config_and_setting_and_adds_one_click_unsubscribe(): void
    {
        $this->search($this->user('sales', 'sales@argento.test'));
        $this->assertFalse(Outreach::realSending());
        config(['fepo.prospecting.real_sending' => true]);
        $this->assertFalse(Outreach::realSending(), 'pe staging trimiterea reală rămâne dezactivată');
        $this->app['env'] = 'production';
        $this->assertFalse(Outreach::realSending(), 'lipsește bifa din setări');
        Setting::put('prospecting.real_sending_enabled', '1');
        $this->assertTrue(Outreach::realSending());

        $admin = $this->user('admin', 'admin@argento.test');
        ContactRule::create(['country' => 'DE', 'recipient_type' => 'departament', 'allowed' => true, 'basis' => 'Temei documentat pentru teste.', 'min_days_between' => 90, 'is_active' => true, 'reviewed_by' => $admin->id, 'reviewed_at' => now()]);
        $p = Prospect::where('domain', 'muster-blech.de')->first();
        $contact = ProspectContact::where('email', 'einkauf@muster-blech.de')->first();
        $c = Campaign::create(['name' => 'Real', 'country' => 'DE', 'language' => 'de', 'sender_name' => 'Vertrieb', 'sender_email' => 'contact@argentometal.ro', 'status' => 'aprobata', 'daily_cap' => 5]);
        $m = CampaignMessage::create(['campaign_id' => $c->id, 'prospect_id' => $p->id, 'contact_id' => $contact->id, 'subject' => 'Stanzteile', 'body' => "Guten Tag,\n\nAbmelden: :optout", 'language' => 'de',
            'status' => 'programat', 'scheduled_at' => now()->subMinute(), 'approved_by' => $admin->id, 'approved_at' => now()]);

        $this->assertSame('trimis', app(Outreach::class)->dispatch($m->id));
        $this->assertNull(app(Outreach::class)->dispatch($m->id), 'un mesaj trimis nu se mai trimite');
        $this->assertSame(1, MailOutbox::where('template', 'outreach')->count());
        $this->assertSame('contactat', $p->refresh()->status);

        foreach (['smtp.host' => 'smtp.example.test', 'smtp.port' => '587', 'smtp.from_email' => 'site@argento.test', 'smtp.encryption' => 'tls'] as $k => $v) {
            Setting::put($k, $v);
        }
        $captured = null;
        Event::listen(MessageSending::class, function (MessageSending $e) use (&$captured) {
            $captured = $e->message;

            return false; // nu se deschide nicio conexiune SMTP în test
        });
        app(Outbox::class)->process(5);
        $this->assertNotNull($captured);
        $this->assertSame('<'.Outreach::optOutUrl($m).'>', $captured->getHeaders()->get('List-Unsubscribe')->getBodyAsString());
        $this->assertSame('List-Unsubscribe=One-Click', $captured->getHeaders()->get('List-Unsubscribe-Post')->getBodyAsString());
        $this->assertSame('contact@argentometal.ro', $captured->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString(e(Outreach::optOutUrl($m)), $captured->getHtmlBody());
        $this->assertStringNotContainsString(':optout', $captured->getHtmlBody());
    }

    public function test_signed_unsubscribe_link_suppresses_the_address_and_removes_queued_messages(): void
    {
        $this->search($this->user('sales', 'sales@argento.test'));
        $p = Prospect::where('domain', 'muster-blech.de')->first();
        $contact = ProspectContact::where('email', 'einkauf@muster-blech.de')->first();
        $c = Campaign::create(['name' => 'X', 'country' => 'DE', 'language' => 'de', 'sender_name' => 'x', 'sender_email' => 'contact@argentometal.ro']);
        $sent = CampaignMessage::create(['campaign_id' => $c->id, 'prospect_id' => $p->id, 'contact_id' => $contact->id, 'subject' => 's', 'body' => "Text\n:optout", 'language' => 'de', 'status' => 'simulat']);
        $c2 = Campaign::create(['name' => 'Y', 'country' => 'DE', 'language' => 'de', 'sender_name' => 'x', 'sender_email' => 'contact@argentometal.ro']);
        $queued = CampaignMessage::create(['campaign_id' => $c2->id, 'prospect_id' => $p->id, 'contact_id' => $contact->id, 'subject' => 's', 'body' => 'b', 'language' => 'de', 'status' => 'programat']);

        $url = Outreach::optOutUrl($sent);
        $this->assertStringContainsString($url, Outreach::render($sent));
        $this->get(route('outreach.optout', ['message' => $sent->id]))->assertForbidden(); // fără semnătură
        $this->get($url)->assertOk()->assertSee('Abmeldung bestätigen')->assertHeader('X-Robots-Tag', 'noindex');

        // One-click (RFC 8058): POST fără sesiune și fără token CSRF.
        $this->post($url, ['List-Unsubscribe' => 'One-Click'])->assertOk()->assertSee('wurde ausgetragen');
        $this->assertSame('dezabonare', Suppression::where('email', 'einkauf@muster-blech.de')->value('reason'));
        $this->assertSame('exclus', $queued->refresh()->status);
        $this->post($url)->assertOk(); // idempotent
        $this->assertSame(1, Suppression::count());
    }

    public function test_fetcher_refuses_private_addresses_and_non_web_urls(): void
    {
        $guard = app(HostGuard::class);
        foreach (['http://127.0.0.1/', 'http://10.1.2.3/admin', 'http://169.254.169.254/latest/meta-data/', 'http://localhost/', 'file:///etc/passwd',
            'ftp://firma.de/', 'https://user:pass@firma.de/', 'https://firma.de:8080/', 'https://server.intern.example/', 'http://[::1]/', 'http://intranet/'] as $u) {
            $this->assertFalse($guard->allows($u), $u);
        }
        $this->assertTrue($guard->allows('https://www.muster-blech.de/'));
        $this->assertNull(app(Fetcher::class)->get('http://192.168.0.10/'));
        Http::assertNothingSent();
    }

    public function test_operators_without_prospecting_permission_cannot_open_it(): void
    {
        $this->as($this->user('engineer', 'eng@argento.test'))->get(route('admin.prospects.index'))->assertForbidden();
        $this->as($this->user('viewer', 'view@argento.test'))->get(route('admin.campaigns.index'))->assertForbidden();
        $sales = $this->user('sales', 'sales@argento.test');
        foreach (['admin.prospects.index', 'admin.prospects.searches', 'admin.campaigns.index', 'admin.prospects.suppressions', 'admin.prospects.rules'] as $r) {
            $this->as($sales)->get(route($r))->assertOk()->assertSee('simulare');
        }
        // Sursa cu cheie lipsă rămâne explicit neconfigurată.
        $this->as($sales)->post(route('admin.prospects.searches.store'), ['name' => 'x', 'countries' => 'DE', 'provider' => 'brave', 'max_results' => 5])
            ->assertSessionHasErrors('provider');
    }
}

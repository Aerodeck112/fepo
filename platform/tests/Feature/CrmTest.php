<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\CrmAttachment;
use App\Models\Crm\CrmCompany;
use App\Models\Crm\CrmContact;
use App\Models\Crm\CrmLead;
use App\Models\Crm\CrmNotification;
use App\Models\Crm\CrmOpportunity;
use App\Models\Crm\CrmProject;
use App\Models\Crm\CrmTask;
use App\Models\QuoteRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\Crm\Duplicates;
use App\Services\Crm\LeadIntake;
use App\Services\Crm\Normalize;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** CRM: testele își creează singure datele și nu depind de conținutul însămânțat al site-ului. */
class CrmTest extends TestCase
{
    use RefreshDatabase;

    private const SESSION = ['admin.2fa_passed' => true];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Setting::flush();
    }

    protected function tearDown(): void
    {
        foreach (CrmAttachment::all() as $a) {
            @unlink($a->absolutePath());
        }
        foreach (QuoteRequest::all() as $q) {
            @rmdir(storage_path('app/private/quotes/'.$q->created_at->format('Y').'/'.$q->id)); // doar dacă e gol: nu atinge fișierele altor medii
        }
        parent::tearDown();
    }

    private function user(string $role, string $name = null): User
    {
        static $n = 0;
        $n++;

        return User::forceCreate([
            'name' => $name ?? ucfirst($role).' '.$n, 'email' => $role.$n.'@fepo.test', 'password' => bcrypt('x'), 'role' => $role, 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now(),
        ]);
    }

    private function as(User $u): static
    {
        return $this->actingAs($u)->withSession(self::SESSION + ['admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    /** Aceeași cale ca formularul public: QuoteController validează și apelează QuoteService::create. */
    private function rfq(array $over = []): QuoteRequest
    {
        return app(QuoteService::class)->create(array_merge([
            'kind' => 'oferta', 'entry' => 'desen', 'name' => 'Ana Ionescu', 'company' => 'Metal Prod S.R.L.', 'email' => 'ana@metalprod.ro',
            'phone' => '0744 123 456', 'city' => 'Cluj-Napoca', 'delivery_country' => 'RO', 'process' => 'stantare_progresiva',
            'description' => 'Console ștanțate, 5000 buc.', 'privacy_accepted_at' => now(), 'source' => 'formular', 'locale' => 'ro',
            'meta' => ['policy_version' => 1],
        ], $over), [], [], 'sesiune-test');
    }

    private function opportunity(array $over = []): CrmOpportunity
    {
        return CrmOpportunity::create($over + ['title' => 'Matriță capac', 'stage' => 'cerere_noua', 'priority' => 'normala', 'stage_changed_at' => now()]);
    }

    public function test_pipeline_has_the_eleven_stages_in_order(): void
    {
        $this->assertSame([
            'cerere_noua' => 'Cerere nouă', 'in_analiza' => 'În analiză', 'documentatie_incompleta' => 'Documentație incompletă',
            'evaluare_tehnica' => 'Evaluare tehnică', 'in_pregatire_oferta' => 'În pregătire ofertă', 'oferta_transmisa' => 'Ofertă transmisă',
            'negociere' => 'Negociere', 'aprobat' => 'Aprobat', 'in_executie' => 'În execuție', 'finalizat' => 'Finalizat', 'pierdut' => 'Pierdut',
        ], CrmOpportunity::STAGES);
    }

    public function test_rfq_creates_company_contact_lead_and_opportunity_with_source_and_utm(): void
    {
        $sales = $this->user('sales');
        $q = $this->rfq(['meta' => [
            'utm_source' => 'Google', 'utm_medium' => 'cpc', 'utm_campaign' => 'stante-2026', 'utm_term' => 'matrite', 'utm_content' => 'anunt-a',
            'landing' => '/servicii/stante', 'referrer' => 'https://www.google.com/search?q=stante', 'vat' => 'RO 1234567', 'website' => 'https://www.metalprod.ro/contact', 'position' => 'Achiziții',
        ]]);

        $company = CrmCompany::sole();
        $this->assertSame('Metal Prod S.R.L.', $company->name);
        $this->assertSame('metalprod', $company->normalized_name);
        $this->assertSame('1234567', $company->vat);
        $this->assertSame('metalprod.ro', $company->domain);
        $this->assertSame('RO', $company->country);
        $this->assertSame('Cluj-Napoca', $company->city);

        $contact = CrmContact::sole();
        $this->assertSame($company->id, $contact->company_id);
        $this->assertSame('ana@metalprod.ro', $contact->normalized_email);
        $this->assertSame('40744123456', $contact->normalized_phone);
        $this->assertSame('Achiziții', $contact->position);

        $lead = CrmLead::sole();
        $this->assertSame('rfq', $lead->form_kind);
        $this->assertSame('google', $lead->source);
        $this->assertSame('formular', $lead->source_detail);
        $this->assertSame(['Google', 'cpc', 'stante-2026', 'matrite', 'anunt-a'], [$lead->utm_source, $lead->utm_medium, $lead->utm_campaign, $lead->utm_term, $lead->utm_content]);
        $this->assertSame('/servicii/stante', $lead->landing_page);
        $this->assertSame('google.com', $lead->referrer_host);
        $this->assertSame('convertit', $lead->status);
        $this->assertSame($q->id, $lead->quote_request_id);

        $o = CrmOpportunity::sole();
        $this->assertSame('cerere_noua', $o->stage);
        $this->assertSame($q->id, $o->quote_request_id);
        $this->assertSame([$company->id, $contact->id, $lead->id], [$o->company_id, $o->contact_id, $o->lead_id]);
        $this->assertStringContainsString($q->reference, $o->title);
        $this->assertSame('stantare_progresiva', $o->service_key);
        $this->assertSame('RO', $o->country);
        // Nicio valoare nu este completată automat.
        $this->assertNull($o->estimated_value);
        $this->assertNull($o->offered_value);
        $this->assertNull($o->accepted_value);
        $this->assertNull($o->currency);
        $this->assertNull($o->first_response_at);
        $this->assertSame(1, CrmActivity::where('subject_type', 'opportunity')->where('subject_id', $o->id)->where('type', 'sistem')->count());
        $this->assertSame(1, CrmNotification::where('user_id', $sales->id)->where('type', 'cerere_noua')->count());
        $this->assertSame(1, AuditLog::where('action', 'crm.lead.preluat')->count());
    }

    public function test_source_falls_back_to_referrer_then_direct_and_assistant_kind(): void
    {
        $this->rfq(['email' => 'a@unu.ro', 'company' => 'Unu', 'meta' => ['referrer' => 'https://www.bing.com/search?q=x']]);
        $this->rfq(['email' => 'b@doi.ro', 'company' => 'Doi', 'phone' => null, 'meta' => ['referrer' => 'https://portal-industrial.example/lista']]);
        $this->rfq(['email' => 'c@trei.ro', 'company' => 'Trei', 'phone' => null, 'source' => 'asistent_ai', 'meta' => null]);
        $this->assertSame(['organic', 'referral', 'direct'], CrmLead::orderBy('id')->pluck('source')->all());
        $this->assertSame('portal-industrial.example', CrmLead::orderBy('id')->skip(1)->first()->referrer_host);
        $this->assertSame('assistant', CrmLead::orderByDesc('id')->first()->form_kind);
    }

    public function test_intake_is_idempotent_per_quote_request(): void
    {
        $q = $this->rfq();
        $first = CrmOpportunity::sole();
        $again = app(LeadIntake::class)->fromQuote($q);
        $this->assertSame($first->id, $again->id);
        app(LeadIntake::class)->fromQuote($q->fresh());
        $this->assertSame([1, 1, 1, 1], [CrmCompany::count(), CrmContact::count(), CrmLead::count(), CrmOpportunity::count()]);
    }

    public function test_contact_message_creates_a_lead_but_no_opportunity(): void
    {
        $q = $this->rfq(['kind' => 'contact', 'source' => 'formular_scurt', 'company' => null, 'email' => 'vizitator@gmail.com']);
        $this->assertNull(app(LeadIntake::class)->fromQuote($q));
        $lead = CrmLead::sole();
        $this->assertSame('contact', $lead->form_kind);
        $this->assertSame('nou', $lead->status);
        $this->assertNull($lead->company_id); // fără firmă declarată, cu email gratuit: nu se inventează o companie
        $this->assertSame(0, CrmOpportunity::count());
        $this->assertSame(0, CrmCompany::count());
    }

    public function test_companies_and_contacts_are_deduplicated(): void
    {
        // 1) același CUI, denumire scrisă altfel
        $this->rfq(['meta' => ['vat' => 'RO1234567']]);
        $this->rfq(['company' => 'METALPROD', 'email' => 'dan@altdomeniu.ro', 'phone' => '0722 000 111', 'name' => 'Dan Pop', 'meta' => ['vat' => '1234567']]);
        $this->assertSame(1, CrmCompany::count());
        // 2) același domeniu de email (nu este furnizor gratuit), altă denumire
        $this->rfq(['company' => 'Metal Prod Group', 'email' => 'maria@metalprod.ro', 'phone' => null, 'name' => 'Maria Pop']);
        $this->assertSame(1, CrmCompany::count());
        // 3) aceeași denumire normalizată, email gratuit
        $this->rfq(['company' => 'SC Metal Prod SRL', 'email' => 'ion.metalprod@gmail.com', 'phone' => null, 'name' => 'Ion Pop']);
        $this->assertSame(1, CrmCompany::count());
        // 4) email gratuit + altă firmă => companie nouă (domeniul gmail.com nu leagă firme)
        $this->rfq(['company' => 'Alt Client SRL', 'email' => 'office.altclient@gmail.com', 'phone' => null, 'name' => 'Geo']);
        $this->assertSame(2, CrmCompany::count());
        $this->assertNull(CrmCompany::orderByDesc('id')->first()->domain);
        // 5) CUI diferit pe același domeniu => companie separată
        $this->rfq(['company' => 'Metal Prod Deutschland GmbH', 'email' => 'hans@metalprod.ro', 'phone' => null, 'name' => 'Hans', 'meta' => ['vat' => 'DE811111111']]);
        $this->assertSame(3, CrmCompany::count());

        // contacte: același email (alt format) => un singur contact; același telefon fără email cunoscut => același contact
        $before = CrmContact::count();
        $this->rfq(['email' => 'ANA@MetalProd.ro', 'phone' => '+40 744 123 456']);
        $this->assertSame($before, CrmContact::count());
        $byPhone = CrmContact::create(['name' => 'Telefon', 'phone' => '0755 555 555', 'normalized_phone' => Normalize::phone('0755 555 555')]);
        $this->rfq(['company' => 'Alt Client SRL', 'email' => 'nou@altclient-firma.ro', 'phone' => '+40755555555', 'name' => 'Telefon']);
        $this->assertSame($before + 1, CrmContact::count());
        $this->assertSame('nou@altclient-firma.ro', $byPhone->fresh()->normalized_email);
        // fiecare cerere are lead-ul și oportunitatea ei
        $this->assertSame(QuoteRequest::count(), CrmLead::count());
        $this->assertSame(QuoteRequest::count(), CrmOpportunity::count());
    }

    public function test_crm_failure_never_loses_the_request(): void
    {
        $this->app->bind(LeadIntake::class, fn () => new class extends LeadIntake
        {
            public function fromQuote(QuoteRequest $q): ?CrmOpportunity
            {
                throw new \RuntimeException('CRM indisponibil');
            }
        });
        $q = $this->rfq();
        $this->assertTrue($q->exists);
        $this->assertSame(1, QuoteRequest::count());
        $this->assertSame(0, CrmLead::count());
    }

    public function test_kanban_move_records_history_first_response_and_creates_project(): void
    {
        $sales = $this->user('sales');
        $engineer = $this->user('engineer');
        $this->travelTo(now()->subHours(5));
        $this->rfq();
        $this->travelBack();
        $o = CrmOpportunity::sole();
        $this->as($sales)->get('/admin/crm/pipeline')->assertOk()->assertSee($o->title)->assertSee('data-kanban-editable', false)->assertSee('Documentație incompletă');

        // mutare prin fetch (kanban)
        $this->as($sales)->postJson(route('admin.crm.opportunities.stage', $o), ['stage' => 'in_analiza', 'order' => [$o->id]])
            ->assertOk()->assertJson(['ok' => true, 'moved' => true, 'stage' => 'in_analiza', 'label' => 'În analiză'])->assertJsonPath('counts.in_analiza', 1);
        $o->refresh();
        $this->assertSame('in_analiza', $o->stage);
        $this->assertNotNull($o->first_response_at);
        $this->assertEqualsWithDelta(300, $o->created_at->diffInMinutes($o->first_response_at), 2);
        $first = $o->first_response_at;
        $h = CrmActivity::where('subject_type', 'opportunity')->where('subject_id', $o->id)->where('type', 'schimbare_etapa')->sole();
        $this->assertSame('Cerere nouă → În analiză', $h->body);
        $this->assertSame(['from' => 'cerere_noua', 'to' => 'in_analiza'], $h->meta);
        $this->assertSame($sales->id, $h->user_id);
        $this->assertSame(1, AuditLog::where('action', 'crm.oportunitate.etapa')->count());

        // mutare fără JavaScript (formular cu listă de etape)
        $this->as($sales)->from(route('admin.crm.opportunities.show', $o))->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'in_executie'])
            ->assertRedirect(route('admin.crm.opportunities.show', $o))->assertSessionHas('status');
        $o->refresh();
        $this->assertTrue($first->equalTo($o->first_response_at)); // primul răspuns nu se rescrie
        $project = CrmProject::sole();
        $this->assertSame([$o->id, $o->company_id, 'activ'], [$project->opportunity_id, $project->company_id, $project->status]);
        $this->as($sales)->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'aprobat']);
        $this->as($sales)->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'in_executie']);
        $this->assertSame(1, CrmProject::count()); // proiectul se creează o singură dată

        // pierdut: motiv + închidere; etapă necunoscută: respinsă
        $this->as($sales)->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'pierdut', 'lost_reason' => 'Preț'])->assertSessionHasNoErrors();
        $o->refresh();
        $this->assertSame(['pierdut', 'Preț'], [$o->stage, $o->lost_reason]);
        $this->assertNotNull($o->closed_at);
        $this->as($sales)->postJson(route('admin.crm.opportunities.stage', $o), ['stage' => 'inventata'])->assertStatus(422);
        $this->as($sales)->get(route('admin.crm.opportunities.show', $o))->assertOk()->assertSee('Istoricul etapelor')->assertSee('În execuție → Pierdut (motiv: Preț)');

        // primul răspuns prin comunicare consemnată + alocare cu notificare
        $second = $this->opportunity();
        $this->as($sales)->post(route('admin.crm.activities.store'), ['subject_type' => 'opportunity', 'subject_id' => $second->id, 'type' => 'nota', 'body' => 'Doar o notă internă.']);
        $this->assertNull($second->fresh()->first_response_at);
        $this->as($sales)->post(route('admin.crm.activities.store'), ['subject_type' => 'opportunity', 'subject_id' => $second->id, 'type' => 'apel', 'body' => 'Am sunat clientul.']);
        $this->assertNotNull($second->fresh()->first_response_at);
        $this->as($sales)->put(route('admin.crm.opportunities.update', $second), ['title' => 'Matriță capac', 'priority' => 'urgenta', 'assignee_id' => $engineer->id, 'due_date' => '2027-01-15', 'estimated_value' => '12500.50', 'currency' => 'EUR'])
            ->assertSessionHasNoErrors();
        $second->refresh();
        $this->assertSame([$engineer->id, 'urgenta', '12500.50', 'EUR'], [$second->assignee_id, $second->priority, $second->estimated_value, $second->currency]);
        $this->assertSame(1, CrmNotification::where('user_id', $engineer->id)->where('type', 'alocare')->count());
        // o valoare fără monedă este respinsă
        $this->as($sales)->put(route('admin.crm.opportunities.update', $second), ['title' => 'X', 'priority' => 'normala', 'offered_value' => '10'])->assertSessionHasErrors('currency');
    }

    public function test_permissions_are_enforced_server_side(): void
    {
        $o = $this->opportunity();
        $none = User::forceCreate(['name' => 'Fără CRM', 'email' => 'fara@fepo.test', 'password' => bcrypt('x'), 'role' => 'necunoscut', 'is_active' => true, 'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
        $urls = ['/admin/crm', '/admin/crm/pipeline', '/admin/crm/lead-uri', '/admin/crm/companii', '/admin/crm/rapoarte', '/admin/crm/duplicate', '/admin/crm/oportunitati/'.$o->id];
        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('admin.login')); // neautentificat
        }
        foreach ($urls as $url) {
            $this->as($none)->get($url)->assertForbidden(); // autentificat, dar fără nicio permisiune crm.*
        }
        $this->as($none)->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'aprobat'])->assertForbidden();

        // doar vizualizare: vede, dar nu modifică, nu vede rapoarte, nu unifică
        $viewer = $this->user('viewer');
        $this->as($viewer)->get('/admin/crm/pipeline')->assertOk()->assertDontSee('data-kanban-editable', false);
        $this->as($viewer)->get('/admin/crm/oportunitati/'.$o->id)->assertOk();
        $this->as($viewer)->postJson(route('admin.crm.opportunities.stage', $o), ['stage' => 'aprobat'])->assertForbidden();
        $this->as($viewer)->post(route('admin.crm.companies.store'), ['name' => 'X'])->assertForbidden();
        $this->as($viewer)->get('/admin/crm/companii/noua')->assertForbidden();
        $this->as($viewer)->get('/admin/crm/rapoarte')->assertForbidden();
        $this->as($viewer)->get('/admin/crm/duplicate')->assertForbidden();
        $this->assertSame('cerere_noua', $o->fresh()->stage);

        // inginer: gestionează, fără rapoarte și fără unificare; marketing: vede + rapoarte, nu modifică
        $engineer = $this->user('engineer');
        $this->as($engineer)->post(route('admin.crm.opportunities.stage', $o), ['stage' => 'evaluare_tehnica'])->assertSessionHasNoErrors();
        $this->assertSame('evaluare_tehnica', $o->fresh()->stage);
        $this->as($engineer)->get('/admin/crm/rapoarte')->assertForbidden();
        $marketing = $this->user('marketing');
        $this->as($marketing)->get('/admin/crm/rapoarte')->assertOk();
        $this->as($marketing)->post(route('admin.crm.leads.store'), [])->assertForbidden();

        // vânzări: tot, mai puțin unificarea și integrarea; administrator: tot
        $sales = $this->user('sales');
        $this->as($sales)->get('/admin/crm/rapoarte')->assertOk();
        $this->as($sales)->get('/admin/crm/duplicate')->assertForbidden();
        $this->as($sales)->post(route('admin.crm.duplicates.merge'), [])->assertForbidden();
        $this->as($sales)->get('/admin/crm/integrare')->assertForbidden();
        $admin = $this->user('admin');
        $this->as($admin)->get('/admin/crm/duplicate')->assertOk();
        $this->as($admin)->get('/admin/crm/integrare')->assertOk();

        $this->assertSame(
            ['admin' => [true, true, true, true], 'sales' => [true, true, true, false], 'engineer' => [true, true, false, false], 'marketing' => [true, false, true, false], 'viewer' => [true, false, false, false]],
            collect(['admin', 'sales', 'engineer', 'marketing', 'viewer'])->mapWithKeys(fn ($r) => [$r => array_map(fn ($p) => (new User(['role' => $r, 'is_active' => true]))->can_($p), ['crm.view', 'crm.manage', 'crm.reports', 'crm.merge'])])->all(),
        );
    }

    public function test_attachments_are_private_and_download_requires_authorization(): void
    {
        $sales = $this->user('sales');
        $o = $this->opportunity();
        $payload = ['subject_type' => 'opportunity', 'subject_id' => $o->id];
        $this->as($sales)->post(route('admin.crm.attachments.store'), $payload + ['file' => UploadedFile::fake()->createWithContent('desen.pdf', "%PDF-1.4\nconfidențial\n%%EOF")])->assertSessionHasNoErrors();
        $a = CrmAttachment::sole();
        $this->assertSame(['opportunity', $o->id, 'desen.pdf', $sales->id], [$a->subject_type, $a->subject_id, $a->original_name, $a->uploaded_by]);
        $this->assertStringStartsWith('crm/opportunity/'.$o->id.'/', $a->path);
        $this->assertStringStartsWith(storage_path('app/private/crm/'), $a->absolutePath());
        $this->assertFileExists($a->absolutePath());
        $this->assertStringNotContainsString('desen', basename($a->path)); // nume aleatoriu pe disc
        $this->assertFalse(str_starts_with($a->absolutePath(), public_path()));
        $this->assertSame(hash_file('sha256', $a->absolutePath()), $a->sha256);

        // fișier periculos deghizat în PDF: respins de UploadInspector
        $this->as($sales)->post(route('admin.crm.attachments.store'), $payload + ['file' => UploadedFile::fake()->createWithContent('script.pdf', '<?php system($_GET[1]);')])->assertSessionHasErrors('file');
        $this->as($sales)->post(route('admin.crm.attachments.store'), $payload + ['file' => UploadedFile::fake()->createWithContent('pagina.html', '<html></html>')])->assertSessionHasErrors('file');
        $this->assertSame(1, CrmAttachment::count());

        // descărcare: doar autentificat și cu drept de gestionare
        $url = route('admin.crm.attachments.download', $a);
        $this->app['auth']->forgetGuards();
        $this->get($url)->assertRedirect(route('admin.login'));
        $this->as($this->user('viewer'))->get($url)->assertForbidden();
        $r = $this->as($sales)->get($url)->assertOk();
        $this->assertStringContainsString('attachment; filename="desen.pdf"', $r->headers->get('Content-Disposition'));
        $this->assertSame('nosniff', $r->headers->get('X-Content-Type-Options'));
        $this->assertSame(1, AuditLog::where('action', 'crm.atasament.descarcat')->count());

        $path = $a->absolutePath();
        $this->as($sales)->delete(route('admin.crm.attachments.destroy', $a))->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist($path);
        $this->assertSame(0, CrmAttachment::count());
    }

    public function test_duplicates_are_listed_and_merged_with_confirmation_and_audit(): void
    {
        $admin = $this->user('admin');
        $keep = CrmCompany::create(['name' => 'Metal Prod SRL', 'normalized_name' => 'metalprod', 'vat' => '1234567']);
        $drop = CrmCompany::create(['name' => 'METALPROD S.R.L.', 'normalized_name' => 'metalprod', 'vat' => '1234567', 'domain' => 'metalprod.ro', 'city' => 'Cluj-Napoca', 'notes' => 'Client vechi.']);
        $other = CrmCompany::create(['name' => 'Alt Client', 'normalized_name' => 'altclient']);
        $c1 = CrmContact::create(['name' => 'Ana', 'company_id' => $keep->id, 'email' => 'ana@metalprod.ro', 'normalized_email' => 'ana@metalprod.ro']);
        $c2 = CrmContact::create(['name' => 'Ana I.', 'company_id' => $drop->id, 'email' => 'ana@metalprod.ro', 'normalized_email' => 'ana@metalprod.ro', 'phone' => '0744 123 456', 'normalized_phone' => '40744123456']);
        $lead = CrmLead::create(['company_id' => $drop->id, 'contact_id' => $c2->id, 'source' => 'direct']);
        $o = $this->opportunity(['company_id' => $drop->id, 'contact_id' => $c2->id]);
        $p = CrmProject::create(['company_id' => $drop->id, 'title' => 'P']);
        $drop->log('nota', 'Notă pe dublură.');
        $task = CrmTask::create(['subject_type' => 'company', 'subject_id' => $drop->id, 'title' => 'Sună']);
        $att = CrmAttachment::create(['subject_type' => 'company', 'subject_id' => $drop->id, 'path' => 'crm/company/x/f.pdf', 'original_name' => 'f.pdf', 'mime' => 'application/pdf', 'size' => 1, 'sha256' => str_repeat('a', 64)]);

        $dup = app(Duplicates::class);
        $groups = $dup->companies();
        $this->assertCount(1, $groups); // aceeași pereche nu apare de două ori (CUI și denumire)
        $this->assertSame('Același CUI / cod TVA', $groups[0]['reason']);
        $this->assertSame([$keep->id, $drop->id], $groups[0]['items']->pluck('id')->all());
        $this->assertSame('Același email', $dup->contacts()[0]['reason']);
        $this->as($admin)->get('/admin/crm/duplicate')->assertOk()->assertSee('Același CUI / cod TVA')->assertSee('Același email')->assertDontSee('Alt Client');

        // fără confirmare nu se unifică nimic
        $this->as($admin)->post(route('admin.crm.duplicates.merge'), ['type' => 'company', 'keep_id' => $keep->id, 'drop_id' => $drop->id])->assertSessionHasErrors('confirm');
        $this->as($admin)->post(route('admin.crm.duplicates.merge'), ['type' => 'company', 'keep_id' => $keep->id, 'drop_id' => $keep->id, 'confirm' => '1'])->assertSessionHasErrors('drop_id');
        $this->assertSame(3, CrmCompany::count());

        $this->as($admin)->post(route('admin.crm.duplicates.merge'), ['type' => 'company', 'keep_id' => $keep->id, 'drop_id' => $drop->id, 'confirm' => '1'])
            ->assertRedirect(route('admin.crm.companies.show', $keep));
        $this->assertNull(CrmCompany::find($drop->id));
        $this->assertSame([$keep->id, $keep->id, $keep->id, $keep->id], [$c2->fresh()->company_id, $lead->fresh()->company_id, $o->fresh()->company_id, $p->fresh()->company_id]);
        $this->assertSame([$keep->id, $keep->id], [$task->fresh()->subject_id, $att->fresh()->subject_id]);
        $this->assertSame(1, $keep->activities()->where('body', 'Notă pe dublură.')->count());
        $keep->refresh();
        $this->assertSame(['metalprod.ro', 'Cluj-Napoca', 'Client vechi.', 'Metal Prod SRL'], [$keep->domain, $keep->city, $keep->notes, $keep->name]);
        $log = AuditLog::where('action', 'crm.companie.unificata')->sole();
        $this->assertSame([$admin->id, $keep->id, $drop->id], [$log->user_id, $log->data['pastrata'], $log->data['eliminata']]);

        $this->as($admin)->post(route('admin.crm.duplicates.merge'), ['type' => 'contact', 'keep_id' => $c1->id, 'drop_id' => $c2->id, 'confirm' => '1'])
            ->assertRedirect(route('admin.crm.contacts.show', $c1));
        $this->assertNull(CrmContact::find($c2->id));
        $this->assertSame([$c1->id, $c1->id], [$lead->fresh()->contact_id, $o->fresh()->contact_id]);
        $this->assertSame('40744123456', $c1->fresh()->normalized_phone);
        $this->assertSame(1, AuditLog::where('action', 'crm.contact.unificat')->count());
        $this->assertSame([], $dup->companies());
        $this->assertSame([], $dup->contacts());
        $this->assertSame(1, CrmCompany::whereKey($other->id)->count());
    }

    public function test_reports_render_with_correct_figures_and_export_csv(): void
    {
        $sales = $this->user('sales');
        $this->rfq(['meta' => ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'stante-2026']]);
        $this->rfq(['company' => 'Werk GmbH', 'email' => 'k@werk.example', 'phone' => null, 'name' => 'Karl', 'delivery_country' => 'DE', 'process' => 'prelucrari_cnc']);
        $this->rfq(['kind' => 'contact', 'company' => null, 'email' => 'x@gmail.com', 'phone' => null, 'name' => 'Vizitator']);
        [$a, $b] = CrmOpportunity::orderBy('id')->get()->all();
        $this->as($sales)->put(route('admin.crm.opportunities.update', $a), ['title' => $a->title, 'priority' => 'normala', 'estimated_value' => '1000', 'accepted_value' => '900', 'currency' => 'EUR', 'country' => 'RO', 'service_key' => 'stantare_progresiva']);
        $this->as($sales)->put(route('admin.crm.opportunities.update', $b), ['title' => $b->title, 'priority' => 'normala', 'estimated_value' => '2500', 'currency' => 'EUR', 'country' => 'DE', 'service_key' => 'prelucrari_cnc']);
        $this->as($sales)->post(route('admin.crm.opportunities.stage', $a), ['stage' => 'aprobat']);

        $r = app(\App\Services\Crm\Reports::class)->build(today()->subMonth(), today(), $sales);
        $this->assertSame(3, $r['requests']['total']);
        $this->assertSame([now()->format('Y-m') => 3], $r['requests']['per_month']);
        $this->assertSame(['direct' => 2, 'google' => 1], $r['sources']);
        $this->assertSame(['google / cpc / stante-2026' => 1], $r['campaigns']);
        $c = $r['conversion'];
        $this->assertSame([3, 2, 1, 2, 1, 0], [$c['leads'], $c['lead_to_opportunity'], $c['lead_to_won'], $c['opportunities'], $c['won'], $c['lost']]);
        $this->assertSame([66.7, 50.0, 33.3], [$c['rate_lead_opportunity'], $c['rate_opportunity_won'], $c['rate_lead_won']]);
        $this->assertSame(['EUR' => 3500.0], $r['open']['value']); // „Aprobat” este încă deschisă
        $this->assertSame(['EUR' => 900.0], $r['accepted']['value']);
        $this->assertSame([1, 1], [$r['first_response']['measured'], $r['first_response']['pending']]);
        $this->assertSame(['DE' => 1, 'RO' => 1], collect($r['countries'])->sortKeys()->all());
        $this->assertSame(['Prelucrări mecanice CNC' => 1, 'Ștanțare progresivă' => 1], collect($r['services'])->sortKeys()->all());
        $this->assertSame(1, $r['stages']['Aprobat']);

        $this->as($sales)->get('/admin/crm/rapoarte')->assertOk()
            ->assertSee('Cereri primite pe luni')->assertSee('Surse lead-uri')->assertSee('Conversie')->assertSee('3.500,00 EUR')->assertSee('900,00 EUR')
            ->assertSee('Timp mediu până la primul răspuns')->assertSee('Proiecte active')->assertSee('Distribuție pe țări')->assertSee('Servicii solicitate')->assertSee('<svg', false)->assertSee('66,7 %');
        $this->as($sales)->get('/admin/crm/rapoarte?from=2026-12-31&to=2026-01-01')->assertSessionHasErrors('to');
        $csv = $this->as($sales)->get('/admin/crm/rapoarte/export')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8')->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF\"Secțiune\";\"Indicator\";\"Valoare\"", $csv);
        $this->assertStringContainsString('"Surse lead-uri";"google";"1"', $csv);
        $this->assertStringContainsString('"Valoare oferte acceptate";"EUR";"900,00"', $csv);
        $this->assertStringContainsString('"Conversie";"Rată lead → oportunitate";"66,7 %"', $csv);
        $this->assertSame(1, AuditLog::where('action', 'crm.raport.export')->count());
    }

    public function test_api_stub_is_off_by_default_and_requires_the_token(): void
    {
        $this->opportunity(['title' => 'Secret SRL – matriță', 'estimated_value' => 5000, 'currency' => 'EUR']);
        $this->opportunity(['stage' => 'negociere']);
        $url = '/api/crm/v1/summary';
        $this->getJson($url)->assertNotFound();
        $this->getJson($url, ['Authorization' => 'Bearer orice'])->assertNotFound();

        // activarea și cheia: doar administratorul, din panou; în baza de date rămâne doar amprenta
        $admin = $this->user('admin');
        $this->as($admin)->post(route('admin.crm.integration.update'), ['action' => 'enable'])->assertSessionHasNoErrors();
        $this->app['auth']->forgetGuards();
        $this->getJson($url)->assertUnauthorized(); // activ, dar fără cheie generată
        $token = $this->as($admin)->post(route('admin.crm.integration.update'), ['action' => 'token'])->getSession()->get('crm_api_token');
        $this->assertNotEmpty($token);
        $this->assertSame(hash('sha256', $token), setting('crm.api_token_hash'));
        $this->assertStringNotContainsString($token, (string) json_encode(Setting::pluck('value')));
        $this->app['auth']->forgetGuards();

        $this->getJson($url)->assertUnauthorized();
        $this->getJson($url, ['Authorization' => 'Bearer gresit'])->assertUnauthorized();
        $this->getJson($url.'?token='.$token)->assertUnauthorized(); // doar în antet
        $r = $this->getJson($url, ['Authorization' => 'Bearer '.$token])->assertOk()->assertJsonCount(11, 'stages')
            ->assertJsonPath('stages.0', ['key' => 'cerere_noua', 'label' => 'Cerere nouă', 'count' => 1])->assertJsonPath('stages.6.count', 1);
        $this->assertSame(['version', 'generated_at', 'stages'], array_keys($r->json()));
        $this->assertStringNotContainsString('Secret', $r->getContent());
        $this->assertStringNotContainsString('5000', $r->getContent());
        $this->assertFalse($r->headers->has('Set-Cookie')); // fără sesiune
        $this->assertNotNull($r->headers->get('X-RateLimit-Limit'));
        $this->post($url, [], ['Authorization' => 'Bearer '.$token])->assertStatus(405); // doar citire

        Setting::put('crm.api_enabled', false);
        $this->getJson($url, ['Authorization' => 'Bearer '.$token])->assertNotFound();
    }

    public function test_manual_lead_conversion_tasks_notifications_and_screens(): void
    {
        $sales = $this->user('sales');
        $engineer = $this->user('engineer');
        $this->rfq();
        $existing = CrmCompany::sole();

        // lead manual pe o firmă existentă (aceeași denumire) => fără dublură
        $this->as($sales)->post(route('admin.crm.leads.store'), ['company_name' => 'Metal Prod SRL', 'contact_name' => 'Radu Marin', 'email' => 'radu@metalprod.ro', 'source' => 'targ', 'source_detail' => 'Demo Metal 2026', 'note' => 'Discuție la stand.'])
            ->assertSessionHasNoErrors();
        $lead = CrmLead::where('form_kind', 'manual')->sole();
        $this->assertSame([$existing->id, 'targ', 'nou'], [$lead->company_id, $lead->source, $lead->status]);
        $this->assertSame(1, CrmCompany::count());
        $this->as($sales)->post(route('admin.crm.leads.status', $lead), ['status' => 'calificat'])->assertSessionHasNoErrors();
        $this->as($sales)->post(route('admin.crm.leads.convert', $lead), ['title' => 'Matriță stand', 'assignee_id' => $engineer->id])->assertSessionHasNoErrors();
        $o = CrmOpportunity::where('lead_id', $lead->id)->sole();
        $this->assertSame(['cerere_noua', $engineer->id, 'convertit'], [$o->stage, $o->assignee_id, $lead->fresh()->status]);
        $this->assertNull($o->estimated_value);
        $this->as($sales)->post(route('admin.crm.leads.convert', $lead))->assertRedirect(route('admin.crm.opportunities.show', $o)); // nu se dublează
        $this->assertSame(1, CrmOpportunity::where('lead_id', $lead->id)->count());

        // sarcină alocată altcuiva => notificare; finalizare
        $this->as($sales)->post(route('admin.crm.tasks.store'), ['subject_type' => 'opportunity', 'subject_id' => $o->id, 'title' => 'Verifică desenul', 'assignee_id' => $engineer->id, 'due_at' => now()->addDay()->format('Y-m-d H:i')])->assertSessionHasNoErrors();
        $task = CrmTask::sole();
        $this->assertSame(['alocare', 'sarcina'], CrmNotification::where('user_id', $engineer->id)->orderBy('id')->pluck('type')->all());
        $this->as($engineer)->get('/admin/crm/notificari')->assertOk()->assertSee('Sarcină nouă: Verifică desenul');
        $this->as($engineer)->get('/admin/crm')->assertOk()->assertSee('Verifică desenul');
        $n = CrmNotification::where('user_id', $engineer->id)->where('type', 'sarcina')->sole();
        $this->as($sales)->post(route('admin.crm.notifications.read', $n))->assertNotFound(); // notificările sunt personale
        $this->as($engineer)->post(route('admin.crm.notifications.read', $n))->assertRedirect($o->crmUrl());
        $this->assertNotNull($n->fresh()->read_at);
        $this->as($engineer)->post(route('admin.crm.tasks.complete', $task))->assertSessionHasNoErrors();
        $this->assertNotNull($task->fresh()->done_at);

        // CRUD companie / contact + toate ecranele
        $this->as($sales)->post(route('admin.crm.companies.store'), ['name' => 'Werk GmbH', 'vat' => 'de 811 222 333', 'country' => 'de', 'website' => 'https://www.werk.example/de'])->assertSessionHasNoErrors();
        $werk = CrmCompany::where('name', 'Werk GmbH')->sole();
        $this->assertSame(['werk', 'DE811222333', 'DE', 'werk.example'], [$werk->normalized_name, $werk->vat, $werk->country, $werk->domain]);
        $this->as($sales)->post(route('admin.crm.contacts.store'), ['name' => 'Karl', 'company_id' => $werk->id, 'email' => 'Karl@Werk.example', 'phone' => '+49 30 123456'])->assertSessionHasNoErrors();
        $karl = CrmContact::where('name', 'Karl')->sole();
        $this->assertSame(['karl@werk.example', '4930123456'], [$karl->normalized_email, $karl->normalized_phone]);
        $project = app(\App\Services\Crm\Pipeline::class)->ensureProject($o, $sales);

        foreach ([
            '/admin/crm' => 'Oportunități pe etape', '/admin/crm/pipeline' => 'Matriță stand', '/admin/crm/oportunitati' => 'Matriță stand', '/admin/crm/oportunitati?stage=open&assignee=me' => 'Oportunități',
            '/admin/crm/oportunitati/noua' => 'Valori (completate doar de personal)', '/admin/crm/oportunitati/'.$o->id => 'Istoric, note și comunicare',
            '/admin/crm/lead-uri' => 'Radu Marin', '/admin/crm/lead-uri/nou' => 'Persoană de contact', '/admin/crm/lead-uri/'.$lead->id => 'Demo Metal 2026',
            '/admin/crm/companii' => 'Werk GmbH', '/admin/crm/companii/noua' => 'Companie nouă', '/admin/crm/companii/'.$existing->id => 'Radu Marin', '/admin/crm/companii/'.$werk->id.'/editare' => 'Werk GmbH',
            '/admin/crm/contacte' => 'Karl', '/admin/crm/contacte/nou' => 'Contact nou', '/admin/crm/contacte/'.$karl->id => 'Karl@Werk.example', '/admin/crm/contacte/'.$karl->id.'/editare' => 'Karl',
            '/admin/crm/proiecte' => 'Matriță stand', '/admin/crm/proiecte/'.$project->id => 'Gestionare', '/admin/crm/sarcini?scope=all&state=all' => 'Verifică desenul',
            '/admin/crm/calendar?scope=all' => 'Verifică desenul', '/admin/crm/calendar?luna=2027-02' => 'februarie 2027', '/admin/crm/notificari' => 'Notificări',
        ] as $url => $text) {
            $this->as($sales)->get($url)->assertOk()->assertSee($text);
        }
        // oportunitatea venită din site trimite la cererea și fișierele ei, prin rutele existente
        $fromSite = CrmOpportunity::whereNotNull('quote_request_id')->sole();
        $this->as($sales)->get('/admin/crm/oportunitati/'.$fromSite->id)->assertOk()->assertSee(route('admin.quotes.show', $fromSite->quote_request_id), false);
        // meniul are grupul CRM cu insigna de notificări necitite
        $this->as($engineer)->get('/admin/crm')->assertSee('Pipeline (kanban)')->assertSee('Notificări');
    }
}

<?php

namespace Tests\Feature;

use App\Http\Middleware\CaptureAttribution;
use App\Models\MailOutbox;
use App\Models\Page;
use App\Models\QuoteFile;
use App\Models\QuoteRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\UploadInspector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Configuratorul RFQ în 5 pași: validare, atribuire, securitatea fișierelor, administrare.
 * Se rulează cu: DB_DATABASE=fepo_test_rfq php artisan test --filter=RfqTest
 */
class RfqTest extends TestCase
{
    use RefreshDatabase;

    private array $tmp = [];

    protected function setUp(): void
    {
        parent::setUp();
        // Pagina formularului vine din seed; dacă lipsește (conținutul este în lucru), testul o creează.
        if (! Page::where('translation_key', 'solicita-oferta')->where('locale', 'ro')->exists()) {
            Page::forceCreate([
                'locale' => 'ro', 'slug' => 'solicita-oferta', 'translation_key' => 'solicita-oferta', 'template' => 'quote',
                'title' => 'Solicită o ofertă', 'status' => 'published', 'is_system' => true, 'published_at' => now(),
                'published_data' => ['title' => 'Solicită o ofertă', 'lead' => null, 'sections' => []],
            ]);
        }
        Setting::put('notifications.recipients', ['comercial@fepo.test']);
    }

    protected function tearDown(): void
    {
        foreach ($this->tmp as $f) {
            @unlink($f);
        }
        // Fișierele create de teste în spațiul privat.
        foreach (QuoteFile::all() as $f) {
            @unlink(storage_path('app/private/'.$f->path));
            @rmdir(dirname(storage_path('app/private/'.$f->path)));
        }
        parent::tearDown();
    }

    /* ───────────── ajutoare ───────────── */

    private function token(): string
    {
        return Crypt::encryptString((string) (time() - 10));
    }

    private function payload(array $over = []): array
    {
        return array_merge([
            '_t' => $this->token(),
            'project_type' => 'proiectare_fabricare_stanta',
            'part_name' => 'Suport lateral', 'material' => 'DC04',
            'company' => 'Exemplu Industrial SRL', 'name' => 'Ana Popescu', 'email' => 'ana@exemplu.test',
            'privacy' => '1',
        ], $over);
    }

    private function rfq(array $over = [], array $files = []): TestResponse
    {
        return $this->post('/solicita-oferta', $this->payload($over) + ($files ? ['files' => $files] : []));
    }

    private function file(string $name, string $content): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }

    private function pdf(string $extra = ''): string
    {
        return "%PDF-1.4\n1 0 obj\n<< /Type /Catalog {$extra} >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";
    }

    private function png(): string
    {
        $img = imagecreatetruecolor(12, 8);
        ob_start();
        imagepng($img);

        return (string) ob_get_clean();
    }

    private function jpg(): string
    {
        $img = imagecreatetruecolor(12, 8);
        ob_start();
        imagejpeg($img);

        return (string) ob_get_clean();
    }

    private function step(): string
    {
        return "ISO-10303-21;\nHEADER;\nFILE_DESCRIPTION(('piesa'),'2;1');\nFILE_NAME('p.step','2026-12-17',(''),(''),'','','');\nFILE_SCHEMA(('AUTOMOTIVE_DESIGN'));\nENDSEC;\nDATA;\nENDSEC;\nEND-ISO-10303-21;\n";
    }

    private function dxf(): string
    {
        return "0\nSECTION\n2\nHEADER\n9\n\$ACADVER\n1\nAC1027\n0\nENDSEC\n0\nSECTION\n2\nENTITIES\n0\nENDSEC\n0\nEOF\n";
    }

    private function stlAscii(): string
    {
        return "solid piesa\nfacet normal 0 0 1\n outer loop\n  vertex 0 0 0\n  vertex 1 0 0\n  vertex 0 1 0\n endloop\nendfacet\nendsolid piesa\n";
    }

    private function stlBinary(): string
    {
        return str_pad('binary stl', 80, "\0").pack('V', 2).str_repeat(str_repeat("\0", 50), 2);
    }

    private function iges(): string
    {
        $line = fn (string $text, string $section, int $n) => str_pad($text, 72).$section.str_pad((string) $n, 7, ' ', STR_PAD_LEFT)."\n";

        return $line('Piesa de test', 'S', 1).$line('1H,,1H;,4HTEST;', 'G', 1).$line('S      1G      1D      0P      0', 'T', 1);
    }

    private function dwg(): string
    {
        return 'AC1027'.str_repeat("\0", 6).random_bytes(200);
    }

    /** @param array<string,string> $entries name => content */
    private function zip(array $entries): string
    {
        $path = tempnam(sys_get_temp_dir(), 'rfqzip');
        $this->tmp[] = $path;
        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        foreach ($entries as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();

        return (string) file_get_contents($path);
    }

    private function assertRejected(UploadedFile $file, string $why): void
    {
        $this->rfq([], [$file])->assertSessionHasErrors(['files.0'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count(), $why);
        $this->assertSame([], session('quote_stash', []), $why.' (nu trebuie păstrat)');
    }

    private function admin(): User
    {
        return User::forceCreate(['name' => 'Admin', 'email' => 'admin@fepo.test', 'password' => bcrypt('Parola-Test-2026'), 'role' => 'admin',
            'is_active' => true, 'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
    }

    private function adminSession(): array
    {
        return ['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()];
    }

    /* ───────────── formularul ───────────── */

    public function test_form_renders_five_steps_and_preselects_type_from_query(): void
    {
        $html = $this->get('/solicita-oferta?tip=matrita')->assertOk()->getContent();
        $this->assertSame(5, substr_count($html, 'class="rfq-step '));
        foreach (array_keys(QuoteRequest::PROJECT_TYPES) as $k) {
            $this->assertStringContainsString('name="project_type" value="'.$k.'"', $html);
        }
        $this->assertMatchesRegularExpression('/name="project_type" value="matrita" required\s+checked/', $html);
        $this->assertStringContainsString('name="company_website"', $html);
        $this->assertStringContainsString('name="website" tabindex="-1"', $html); // honeypot
        $this->assertStringContainsString('name="files[]"', $html);
        $this->assertStringContainsString('.zip', $html);
        // niciun preț și niciun handler inline (CSP strict)
        $this->assertDoesNotMatchRegularExpression('/\son(click|change|submit|input)=/i', $html);
        $this->assertDoesNotMatchRegularExpression('/\b(EUR|RON|lei)\b|€/u', strip_tags(substr($html, strpos($html, '<section class="rfq"'), 30000)));
        // o valoare necunoscută în ?tip= este ignorată
        $this->assertDoesNotMatchRegularExpression('/name="project_type"[^>]*checked/', $this->get('/solicita-oferta?tip=altceva')->getContent());
    }

    public function test_full_submission_is_stored_with_reference_emails_and_attribution(): void
    {
        // Prima vizită a sesiunii: UTM + pagina de intrare + gazda site-ului de proveniență.
        $this->withHeader('Referer', 'https://www.google.com/search?q=termen+privat')
            ->get('/solicita-oferta?utm_source=google&utm_medium=cpc&utm_campaign=stante-2026&utm_term=stanta+progresiva&utm_content=%3Cb%3Eanunt%3C%2Fb%3E')->assertOk();
        // O vizită ulterioară nu suprascrie prima atingere.
        $this->get('/solicita-oferta?utm_source=altceva')->assertOk();

        $res = $this->rfq([
            'project_type' => 'proiectare_fabricare_stanta', 'part_name' => 'Suport lateral stânga', 'description' => 'Piesă din tablă, cu două îndoiri.',
            'material' => 'DC04', 'thickness' => '1,5 mm', 'dimensions' => '120 × 60 × 25 mm', 'tolerances' => '±0,1 mm la găuri',
            'quantity' => '5.000 buc.', 'annual_volume' => '60.000 buc./an', 'operations' => ['decupare', 'indoire', 'perforare'],
            'die_type' => 'progresiva', 'press_specs' => 'Forță 160 tf, masă 1200 × 800 mm', 'deadline' => now()->addMonths(3)->toDateString(),
            'deadline_note' => 'prima livrare în primăvară', 'special_requirements' => 'Raport de măsurători la recepție.',
            'drawing_after_nda' => '1',
            'company' => 'Exemplu Industrial SRL', 'vat' => 'RO12345678', 'country' => 'DE', 'city' => 'München',
            'name' => 'Ana Popescu', 'position' => 'Inginer achiziții', 'email' => 'ana@exemplu.test', 'phone' => '+40 721 000 000',
            'company_website' => 'www.exemplu-industrial.test', 'message' => 'Vă rog să mă contactați pe email.', 'marketing' => '1',
            '_idem' => 'rfq-test-0000000000000001',
        ], [$this->file('desen piesă.pdf', $this->pdf())]);
        $res->assertRedirect(route('quote.sent'));

        $q = QuoteRequest::firstOrFail();
        $this->assertMatchesRegularExpression('/^RFQ-'.now()->format('Y').'-\d{5}$/', $q->reference);
        $this->assertSame(sprintf('RFQ-%s-%05d', now()->format('Y'), $q->id), $q->reference);
        $this->assertSame('oferta', $q->kind);
        $this->assertSame('rfq', $q->source);
        $this->assertSame('proiectare_fabricare_stanta', $q->project_type);
        $this->assertSame('Suport lateral stânga', $q->part_name);
        $this->assertSame(['decupare', 'perforare', 'indoire'], $q->operations); // ordinea din formular
        $this->assertSame('progresiva', $q->die_type);
        $this->assertSame('Forță 160 tf, masă 1200 × 800 mm', $q->press_specs);
        $this->assertSame('Raport de măsurători la recepție.', $q->special_requirements);
        $this->assertFalse($q->needs_consulting);
        $this->assertTrue($q->drawing_after_nda);
        $this->assertSame('RO12345678', $q->vat);
        $this->assertSame('DE', $q->delivery_country);
        $this->assertSame('München', $q->city);
        $this->assertSame('Inginer achiziții', $q->position);
        $this->assertSame('www.exemplu-industrial.test', $q->website);
        $this->assertSame('Vă rog să mă contactați pe email.', $q->message);
        $this->assertSame('1,5 mm', $q->thickness);
        $this->assertSame('60.000 buc./an', $q->annual_volume);
        $this->assertTrue($q->marketing_consent);
        $this->assertNotNull($q->privacy_accepted_at);
        $this->assertNotNull($q->deadline);

        // atribuire: exact aceste chei, referrer = doar gazda, text simplu
        foreach (QuoteRequest::ATTRIBUTION_KEYS as $k) {
            $this->assertArrayHasKey($k, $q->meta);
        }
        $this->assertSame('google', $q->meta['utm_source']);
        $this->assertSame('cpc', $q->meta['utm_medium']);
        $this->assertSame('stante-2026', $q->meta['utm_campaign']);
        $this->assertSame('stanta progresiva', $q->meta['utm_term']);
        $this->assertSame('anunt', $q->meta['utm_content']);
        $this->assertSame('/solicita-oferta', $q->meta['landing']);
        $this->assertSame('www.google.com', $q->meta['referrer']);

        // fișierul: privat, nume aleator, fără scanare pretinsă
        $f = $q->files()->firstOrFail();
        $this->assertSame('desen piesă.pdf', $f->original_name);
        $this->assertMatchesRegularExpression('#^quotes/\d{4}/\d+/[A-Za-z0-9]{40}\.pdf$#', $f->path);
        $this->assertFileExists(storage_path('app/private/'.$f->path));
        $this->assertSame('not_scanned', $f->scan_status);

        // două emailuri în coadă: clientul și departamentul comercial; niciun atașament
        $mails = MailOutbox::where('related_type', 'quote')->where('related_id', $q->id)->get();
        $this->assertCount(2, $mails);
        $this->assertSame(['client_confirmation', 'team_new_quote'], $mails->pluck('template')->sort()->values()->all());
        $this->assertSame('ana@exemplu.test', $mails->firstWhere('template', 'client_confirmation')->to_email);
        $this->assertSame('comercial@fepo.test', $mails->firstWhere('template', 'team_new_quote')->to_email);
        foreach ($mails as $m) {
            $this->assertArrayNotHasKey('attach', (array) $m->payload);
            $this->assertStringContainsString($q->reference, $m->subject);
        }

        // confirmarea arată numărul RFQ și emite evenimentul o singură dată
        $sent = $this->get(route('quote.sent'))->assertOk()->assertSee($q->reference);
        $this->assertStringContainsString('rfq_submitted', $sent->getContent());
        $this->assertStringContainsString('proiectare_fabricare_stanta', $sent->getContent());
        $this->assertStringNotContainsString('ana@exemplu.test', $sent->getContent());
        $again = $this->get(route('quote.sent'))->assertOk();
        $this->assertStringNotContainsString('rfq_submitted', $again->getContent());
        $this->assertStringNotContainsString('data-rfq-track', $again->getContent());
    }

    public function test_rfq_numbers_are_unique_and_sequential_per_request(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->rfq(['_idem' => 'rfq-unique-0000000000000000'.$i])->assertRedirect(route('quote.sent'));
        }
        $refs = QuoteRequest::orderBy('id')->pluck('reference')->all();
        $this->assertCount(3, array_unique($refs));
        foreach ($refs as $r) {
            $this->assertMatchesRegularExpression('/^RFQ-\d{4}-\d{5}$/', $r);
        }
        // coloana are index unic: o referință duplicată este refuzată de baza de date
        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        QuoteRequest::create(['reference' => $refs[0], 'name' => 'X', 'email' => 'x@exemplu.test']);
    }

    public function test_crm_lead_and_opportunity_are_created_with_attribution(): void
    {
        $this->withHeader('Referer', 'https://www.google.com/')->get('/solicita-oferta?utm_source=google&utm_medium=cpc&utm_campaign=stante')->assertOk();
        $this->rfq(['vat' => 'RO12345678', 'position' => 'Inginer achiziții', 'company_website' => 'www.exemplu-industrial.test', 'country' => 'RO', 'city' => 'Cluj-Napoca'])
            ->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();

        $lead = \App\Models\Crm\CrmLead::where('quote_request_id', $q->id)->firstOrFail();
        $this->assertSame('rfq', $lead->form_kind);
        $this->assertSame('google', $lead->source);
        $this->assertSame('google', $lead->utm_source);
        $this->assertSame('cpc', $lead->utm_medium);
        $this->assertSame('stante', $lead->utm_campaign);
        $this->assertSame('/solicita-oferta', $lead->landing_page);
        $this->assertSame('rfq', $lead->source_detail);

        $opp = \App\Models\Crm\CrmOpportunity::where('quote_request_id', $q->id)->firstOrFail();
        $this->assertStringContainsString($q->reference, $opp->title);
        $this->assertSame(\App\Models\Crm\CrmOpportunity::FIRST_STAGE, $opp->stage);
        $this->assertSame(1, \App\Models\Crm\CrmOpportunity::count());

        $company = \App\Models\Crm\CrmCompany::findOrFail($lead->company_id);
        $this->assertSame('Exemplu Industrial SRL', $company->name);
        $this->assertStringContainsString('12345678', (string) $company->vat);
        $this->assertSame('www.exemplu-industrial.test', $company->website);
        $this->assertSame('Cluj-Napoca', $company->city);
        $contact = \App\Models\Crm\CrmContact::findOrFail($lead->contact_id);
        $this->assertSame('Ana Popescu', $contact->name);
        $this->assertSame('Inginer achiziții', $contact->position);

        // mesajul de contact: lead, fără oportunitate
        $this->post('/mesaj', ['_t' => $this->token(), 'name' => 'Dan Ionescu', 'email' => 'dan@exemplu.test', 'message' => 'Aș dori să discutăm despre un proiect.', 'privacy' => '1'])
            ->assertRedirect(route('quote.sent'));
        $msg = QuoteRequest::where('kind', 'contact')->firstOrFail();
        $this->assertSame('contact', \App\Models\Crm\CrmLead::where('quote_request_id', $msg->id)->firstOrFail()->form_kind);
        $this->assertSame(1, \App\Models\Crm\CrmOpportunity::count());
    }

    public function test_emails_render_new_fields_and_link_to_admin_without_attachments(): void
    {
        $this->rfq(['operations' => ['ambutisare'], 'die_type' => 'transfer', 'press_specs' => 'cursă 200 mm', 'vat' => 'RO99', 'position' => 'Director tehnic'],
            [$this->file('model.step', $this->step())])->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::with('files')->firstOrFail();
        $team = view('emails.team-quote', ['q' => $q])->render();
        foreach ([$q->reference, 'Proiectare și fabricare ștanță', 'Suport lateral', 'DC04', 'Ambutisare', 'Transfer', 'cursă 200 mm', 'RO99', 'Director tehnic', 'model.step', '/admin/cereri/'.$q->id, 'nu sunt atașate'] as $needle) {
            $this->assertStringContainsString($needle, $team);
        }
        $client = view('emails.client-confirmation', ['q' => $q])->render();
        $this->assertStringContainsString($q->reference, $client);
        $this->assertStringContainsString('Suport lateral', $client);
        $this->assertStringNotContainsString('/admin/', $client);
        $this->assertStringNotContainsString('model.step', $client);
    }

    public function test_consulting_checkbox_relaxes_technical_fields(): void
    {
        // fără bifă: materialul și denumirea / descrierea sunt obligatorii
        $this->rfq(['part_name' => '', 'material' => ''])->assertSessionHasErrors(['part_name', 'material'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count());
        // descrierea ține loc de denumire
        $this->rfq(['part_name' => '', 'description' => 'Carcasă ambutisată', '_idem' => 'rfq-test-0000000000000002'])->assertRedirect(route('quote.sent'));
        // cu bifă: niciun câmp tehnic nu mai este obligatoriu
        $this->rfq(['part_name' => '', 'material' => '', 'needs_consulting' => '1', 'project_type' => 'analiza_tehnica', '_idem' => 'rfq-test-0000000000000003'])
            ->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::where('project_type', 'analiza_tehnica')->firstOrFail();
        $this->assertTrue($q->needs_consulting);
        $this->assertNull($q->material);
        $this->assertNull($q->part_name);
        $this->assertSame(2, QuoteRequest::count());
    }

    public function test_required_fields_and_invalid_values_are_rejected_and_input_is_kept(): void
    {
        $res = $this->rfq(['project_type' => '', 'company' => '', 'name' => '', 'email' => 'nu-e-email', 'privacy' => '']);
        $res->assertRedirect()->assertSessionHasErrors(['project_type', 'company', 'name', 'email', 'privacy'], null, 'oferta')->assertSessionHasInput('material', 'DC04');
        $this->rfq(['project_type' => 'inexistent'])->assertSessionHasErrors(['project_type'], null, 'oferta');
        $this->rfq(['operations' => ['decupare', 'frezare']])->assertSessionHasErrors(['operations.1'], null, 'oferta');
        $this->rfq(['die_type' => 'altceva'])->assertSessionHasErrors(['die_type'], null, 'oferta');
        $this->rfq(['country' => 'XX'])->assertSessionHasErrors(['country'], null, 'oferta');
        $this->rfq(['deadline' => now()->subDay()->toDateString()])->assertSessionHasErrors(['deadline'], null, 'oferta');
        $this->rfq(['phone' => 'abc'])->assertSessionHasErrors(['phone'], null, 'oferta');
        $this->rfq(['vat' => '<script>'])->assertSessionHasErrors(['vat'], null, 'oferta');
        $this->rfq(['company_website' => 'javascript:alert(1)'])->assertSessionHasErrors(['company_website'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count());
        $this->assertSame(0, MailOutbox::count());

        // după o eroare, formularul se redeschide la primul pas cu eroare și păstrează valorile
        $this->rfq(['company' => '', 'part_name' => 'Flanșă', 'operations' => ['fasonare']]);
        $html = $this->get('/solicita-oferta')->assertOk()->getContent();
        $this->assertStringContainsString('data-start-step="4"', $html);
        $this->assertStringContainsString('value="Flanșă"', $html);
        $this->assertMatchesRegularExpression('/name="operations\[\]" value="fasonare"\s+checked/', $html);
        $this->assertStringContainsString('id="rfq-company-err"', $html);
        $this->assertStringContainsString('Completați denumirea companiei.', $html);
    }

    public function test_honeypot_time_trap_and_idempotency(): void
    {
        $this->rfq(['website' => 'http://spam.example'])->assertSessionHas('quote_failed');
        $this->rfq(['_t' => Crypt::encryptString((string) time())])->assertSessionHas('quote_failed'); // trimis prea repede
        $this->rfq(['_t' => 'invalid'])->assertSessionHas('quote_failed');
        $this->rfq(['message' => 'http://a.test http://b.test http://c.test http://d.test'])->assertSessionHas('quote_failed');
        $this->assertSame(0, QuoteRequest::count());
        // câmpul real pentru site-ul companiei nu declanșează capcana
        $this->rfq(['company_website' => 'https://exemplu.test', '_idem' => 'rfq-idem-000000000000000001'])->assertRedirect(route('quote.sent'));
        $this->assertSame(1, QuoteRequest::count());
        // aceeași cheie de idempotență: nicio a doua cerere, niciun email în plus
        $this->rfq(['company' => 'Altă Firmă SRL', '_idem' => 'rfq-idem-000000000000000001'])->assertRedirect(route('quote.sent'));
        $this->assertSame(1, QuoteRequest::count());
        $this->assertSame(2, MailOutbox::count());
        $this->assertSame('https://exemplu.test', QuoteRequest::first()->website);
    }

    public function test_rate_limit_blocks_a_burst_of_requests(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->rfq(['_idem' => 'rfq-burst-00000000000000000'.$i])->assertRedirect(route('quote.sent'));
        }
        $this->rfq(['_idem' => 'rfq-burst-000000000000000009'])->assertSessionHas('quote_failed');
        $this->assertSame(6, QuoteRequest::count());
    }

    public function test_contact_message_records_source_and_attribution(): void
    {
        $this->get('/contact?utm_source=newsletter&utm_medium=email')->assertOk();
        $this->post('/mesaj', ['_t' => $this->token(), 'name' => 'Dan Ionescu', 'email' => 'dan@exemplu.test', 'message' => 'Aș dori să discutăm despre un proiect.', 'privacy' => '1'])
            ->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();
        $this->assertSame('contact', $q->kind);
        $this->assertSame('contact', $q->source);
        $this->assertMatchesRegularExpression('/^MSG-\d{4}-\d{5}$/', $q->reference);
        $this->assertSame('newsletter', $q->meta['utm_source']);
        $this->assertSame('email', $q->meta['utm_medium']);
        $this->assertSame('/contact', $q->meta['landing']);
        $this->assertNull($q->meta['referrer']);
        $sent = $this->get(route('quote.sent'))->assertOk()->assertSee($q->reference);
        $this->assertStringContainsString('contact_submitted', $sent->getContent());
        $this->assertStringNotContainsString('contact_submitted', $this->get(route('quote.sent'))->getContent());
    }

    public function test_attribution_ignores_own_referrer_long_values_and_admin_requests(): void
    {
        $this->get('/admin/login?utm_source=intern');
        $this->assertNull(session(CaptureAttribution::SESSION_KEY));
        $this->withHeader('Referer', url('/contact'))->get('/solicita-oferta?utm_source='.str_repeat('a', 300).'&utm_medium[]=x')->assertOk();
        $a = session(CaptureAttribution::SESSION_KEY);
        $this->assertSame(CaptureAttribution::KEYS, array_keys($a));
        $this->assertSame(120, mb_strlen($a['utm_source']));
        $this->assertNull($a['utm_medium']);   // tablou în loc de text
        $this->assertNull($a['referrer']);     // propriul site nu este „proveniență”
        $this->assertSame('/solicita-oferta', $a['landing']);
    }

    /* ───────────── fișiere acceptate ───────────── */

    public function test_valid_samples_of_every_allowed_type_are_accepted(): void
    {
        config(['fepo.uploads.quote_max_files' => 12]);
        $files = [
            $this->file('desen.pdf', $this->pdf()),
            $this->file('foto.png', $this->png()),
            $this->file('foto.jpg', $this->jpg()),
            $this->file('foto2.JPEG', $this->jpg()),
            $this->file('model.step', $this->step()),
            $this->file('model.stp', $this->step()),
            $this->file('contur.dxf', $this->dxf()),
            $this->file('piesa-ascii.stl', $this->stlAscii()),
            $this->file('piesa-binar.stl', $this->stlBinary()),
            $this->file('model.igs', $this->iges()),
            $this->file('plan.dwg', $this->dwg()),
            $this->file('documentatie.zip', $this->zip(['desene/desen.pdf' => $this->pdf(), 'model/contur.dxf' => $this->dxf(), 'foto.png' => $this->png()])),
        ];
        $res = $this->rfq([], $files);
        $this->assertSame([], session('errors')?->getBag('oferta')->all() ?? []);
        $res->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();
        $this->assertSame(12, $q->files()->count());
        foreach ($q->files as $f) {
            $this->assertFileExists(storage_path('app/private/'.$f->path));
            $this->assertSame('not_scanned', $f->scan_status, $f->original_name);
            $this->assertStringNotContainsString(pathinfo($f->original_name, PATHINFO_FILENAME), basename($f->path));
        }
        $this->assertContains(config('fepo.uploads.quote_extensions'), [['pdf', 'dwg', 'dxf', 'step', 'stp', 'iges', 'igs', 'stl', 'jpg', 'jpeg', 'png', 'zip']]);
    }

    /* ───────────── fișiere respinse ───────────── */

    public function test_php_disguised_as_pdf_is_rejected(): void
    {
        $this->assertRejected($this->file('desen.pdf', '<?php system($_GET[1]);'), 'php cu extensia pdf');
        $this->assertRejected($this->file('desen.pdf', $this->pdf().str_repeat('x', 6000).'<?php echo 1; ?>'), 'pdf cu php în interior');
        $this->assertRejected($this->file('desen.php.pdf', $this->pdf()), 'extensie dublă cu parte executabilă');
        $this->assertRejected($this->file('script.php', '<?php echo 1;'), 'extensie nepermisă');
        $this->assertRejected($this->file('contur.dxf', "0\nSECTION\n2\nHEADER\n<?= 1 ?>\n0\nENDSEC\n"), 'tag php scurt în dxf');
    }

    public function test_svg_is_rejected(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>';
        $this->assertRejected($this->file('logo.svg', $svg), 'extensia svg');
        $this->assertRejected($this->file('logo.png', $svg), 'svg cu extensia png');
        $this->assertRejected($this->file('logo.svg.png', $this->png()), 'png cu „svg” în nume');
    }

    public function test_html_is_rejected(): void
    {
        $html = '<!DOCTYPE html><html><body><script>alert(1)</script></body></html>';
        $this->assertRejected($this->file('pagina.html', $html), 'extensia html');
        $this->assertRejected($this->file('pagina.pdf', $html), 'html cu extensia pdf');
        $this->assertRejected($this->file('model.step', "ISO-10303-21;\nHEADER;\n<script>alert(1)</script>\nENDSEC;\n"), 'script în step');
    }

    public function test_wrong_magic_bytes_are_rejected(): void
    {
        $this->assertRejected($this->file('desen.pdf', $this->png()), 'png cu extensia pdf');
        $this->assertRejected($this->file('foto.png', $this->jpg()), 'jpeg cu extensia png');
        $this->assertRejected($this->file('foto.jpg', "\xFF\xD8\xFF\xE0".str_repeat('x', 200)), 'jpeg care nu se decodează');
        $this->assertRejected($this->file('plan.dwg', 'acesta este un text, nu un desen'), 'text cu extensia dwg');
        $this->assertRejected($this->file('model.step', 'un text oarecare'), 'text cu extensia step');
        $this->assertRejected($this->file('model.igs', "o linie scurtă\n"), 'text cu extensia igs');
        $this->assertRejected($this->file('contur.dxf', 'nu este dxf'), 'text cu extensia dxf');
        $this->assertRejected($this->file('piesa.stl', str_repeat('z', 300)), 'date oarecare cu extensia stl');
        $this->assertRejected($this->file('arhiva.zip', $this->pdf()), 'pdf cu extensia zip');
        $this->assertRejected($this->file('program.pdf', "MZ\x90\x00".str_repeat("\0", 100)), 'executabil cu extensia pdf');
        $this->assertRejected($this->file('gol.pdf', ''), 'fișier gol');
    }

    public function test_oversize_files_are_rejected(): void
    {
        config(['fepo.uploads.quote_max_kb' => 2]);
        $this->assertRejected($this->file('mare.pdf', $this->pdf().str_repeat('0', 4096)), 'fișier peste limita pe fișier');

        // limita totală: fiecare fișier este în limită, dar împreună o depășesc
        config(['fepo.uploads.quote_max_kb' => 4, 'fepo.uploads.quote_total_max_kb' => 5]);
        $a = $this->file('a.pdf', $this->pdf().str_repeat('0', 3000));
        $b = $this->file('b.pdf', $this->pdf().str_repeat('1', 3000));
        $this->rfq([], [$a, $b])->assertSessionHasErrors(['files'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_too_many_files_are_rejected(): void
    {
        config(['fepo.uploads.quote_max_files' => 2]);
        $files = [$this->file('1.pdf', $this->pdf()), $this->file('2.pdf', $this->pdf()), $this->file('3.pdf', $this->pdf())];
        $this->rfq([], $files)->assertSessionHasErrors(['files'], null, 'oferta');
        $this->assertSame(0, QuoteRequest::count());
        $this->assertLessThanOrEqual(2, count(session('quote_stash', [])));
    }

    public function test_zip_with_traversal_entry_is_rejected(): void
    {
        $this->assertRejected($this->file('a.zip', $this->zip(['../../evil.pdf' => $this->pdf()])), 'traversare relativă');
        $this->assertRejected($this->file('b.zip', $this->zip(['/etc/desen.pdf' => $this->pdf()])), 'cale absolută');
        $this->assertRejected($this->file('c.zip', $this->zip(['desene\\..\\..\\evil.pdf' => $this->pdf()])), 'traversare cu backslash');
    }

    public function test_zip_with_disallowed_entry_is_rejected(): void
    {
        $this->assertRejected($this->file('a.zip', $this->zip(['desen.pdf' => $this->pdf(), 'run.exe' => "MZ\x90\x00"])), 'executabil în arhivă');
        $this->assertRejected($this->file('b.zip', $this->zip(['shell.php' => '<?php echo 1;'])), 'php în arhivă');
        $this->assertRejected($this->file('c.zip', $this->zip(['interior.zip' => $this->zip(['desen.pdf' => $this->pdf()])])), 'arhivă imbricată');
        $this->assertRejected($this->file('d.zip', $this->zip(['desen.php.pdf' => $this->pdf()])), 'extensie dublă în arhivă');
        $this->assertRejected($this->file('e.zip', $this->zip(['desen.pdf' => '<html><script>alert(1)</script></html>'])), 'html deghizat în arhivă');
        $this->assertRejected($this->file('f.zip', $this->zip(['note.txt' => 'text'])), 'tip în afara listei');
    }

    public function test_zip_bomb_and_oversized_archives_are_rejected(): void
    {
        // 3 MB de date repetitive → raport de compresie de ordinul sutelor
        $bomb = $this->zip(['mare.dxf' => $this->dxf().str_repeat("0\n", 1_500_000)]);
        $this->assertLessThan(60_000, strlen($bomb));
        $this->assertRejected($this->file('bomba.zip', $bomb), 'raport de compresie');

        config(['fepo.uploads.zip_max_entries' => 3]);
        $many = [];
        for ($i = 0; $i < 4; $i++) {
            $many["d{$i}.pdf"] = $this->pdf();
        }
        $this->assertRejected($this->file('multe.zip', $this->zip($many)), 'prea multe intrări');

        config(['fepo.uploads.zip_max_entries' => 200, 'fepo.uploads.zip_max_uncompressed_kb' => 1, 'fepo.uploads.zip_max_ratio' => 100000]);
        $this->assertRejected($this->file('mare.zip', $this->zip(['d.pdf' => $this->pdf().random_bytes(3000)])), 'dimensiune necomprimată');
    }

    public function test_valid_files_are_stashed_when_another_file_is_rejected(): void
    {
        $this->rfq([], [$this->file('bun.pdf', $this->pdf()), $this->file('rau.pdf', '<?php echo 1;')])
            ->assertRedirect();
        // (erorile și valorile păstrate se verifică în pagina redeschisă: aserțiunile de sesiune ale testului le-ar consuma)
        $this->assertSame(0, QuoteRequest::count());
        $stash = session('quote_stash');
        $this->assertCount(1, $stash);
        $this->assertSame('bun.pdf', $stash[0]['name']);
        $html = $this->get('/solicita-oferta')->getContent();
        $this->assertStringContainsString('bun.pdf', $html);
        $this->assertStringContainsString('data-start-step="3"', $html);
        $this->assertStringContainsString('name="stash_remove[]"', $html);
        $this->assertStringContainsString('value="Exemplu Industrial SRL"', $html);
        $this->assertStringContainsString('rau.pdf', $html); // mesajul de eroare al fișierului respins
        // retrimitere fără fișiere noi: cel păstrat este atașat cererii
        $this->rfq()->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();
        $this->assertSame(['bun.pdf'], $q->files->pluck('original_name')->all());
        $this->assertSame('not_scanned', $q->files->first()->scan_status);
        $this->assertNull(session('quote_stash'));
    }

    /* ───────────── PDF activ, antivirus ───────────── */

    public function test_pdf_with_javascript_is_flagged_and_shown_with_a_warning(): void
    {
        $this->rfq([], [
            $this->file('activ.pdf', $this->pdf('/OpenAction << /S /JavaScript /JS (app.alert(1)) >>')),
            $this->file('lansare.pdf', $this->pdf('/AA << /O << /S /Launch /F (cmd.exe) >> >>')),
            $this->file('curat.pdf', $this->pdf('/Lang (ro) /JSXyz 1')),
        ])->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();
        $files = $q->files->keyBy('original_name');
        $this->assertSame('flagged', $files['activ.pdf']->scan_status);
        $this->assertStringContainsString('/JavaScript', $files['activ.pdf']->scan_note);
        $this->assertStringContainsString('/JS', $files['activ.pdf']->scan_note);
        $this->assertStringContainsString('nescanat', $files['activ.pdf']->scan_note);
        $this->assertSame('flagged', $files['lansare.pdf']->scan_status);
        $this->assertStringContainsString('/Launch', $files['lansare.pdf']->scan_note);
        $this->assertSame('not_scanned', $files['curat.pdf']->scan_status);
        $this->assertNull($files['curat.pdf']->scan_note);
        $this->assertSame(['/EmbeddedFile'], app(UploadInspector::class)->pdfActiveContent(tap(tempnam(sys_get_temp_dir(), 'pdf'), function ($p) {
            $this->tmp[] = $p;
            file_put_contents($p, $this->pdf('/Names << /EmbeddedFiles 2 0 R >> /Type /EmbeddedFile'));
        })));

        $admin = $this->admin();
        $show = $this->actingAs($admin)->withSession($this->adminSession())->get(route('admin.quotes.show', $q))->assertOk()->getContent();
        $this->assertStringContainsString('Atenție: conținut activ', $show);
        $this->assertStringContainsString('PDF cu conținut activ: /JavaScript, /JS', $show);
        $this->assertStringContainsString('Nescanat antivirus', $show);
        // lista: marcaj de avertisment + filtrul după avertisment
        $this->actingAs($admin)->withSession($this->adminSession())->get(route('admin.quotes.index', ['scan' => 'atentie']))->assertOk()->assertSee($q->reference);
        $this->assertStringContainsString('avertisment', view('emails.team-quote', ['q' => $q->fresh('files')])->render());
    }

    public function test_optional_antivirus_result_is_recorded_and_infected_files_are_rejected(): void
    {
        // Un „clamscan” de test: cod 1 dacă fișierul conține semnătura, altfel 0 (la fel ca scanerul real).
        $dir = sys_get_temp_dir().'/rfq-av-'.bin2hex(random_bytes(4));
        mkdir($dir, 0700);
        $bin = $dir.'/clamscan';
        file_put_contents($bin, "#!/bin/sh\nfor last; do :; done\nif grep -q 'TEST-SEMNATURA-VIRUS' \"\$last\"; then echo \"\$last: Test.Signature FOUND\"; exit 1; fi\nexit 0\n");
        chmod($bin, 0700);
        $this->tmp[] = $bin;
        config(['fepo.uploads.clamav_path' => $bin]);
        try {
            $this->assertRejected($this->file('infectat.pdf', $this->pdf().'TEST-SEMNATURA-VIRUS'), 'fișier respins de antivirus');
            $this->rfq([], [$this->file('curat.pdf', $this->pdf()), $this->file('activ.pdf', $this->pdf('/S /JavaScript'))])->assertRedirect(route('quote.sent'));
            $files = QuoteRequest::firstOrFail()->files->keyBy('original_name');
            $this->assertSame('clean', $files['curat.pdf']->scan_status);
            $this->assertSame('flagged', $files['activ.pdf']->scan_status);
            $this->assertStringContainsString('antivirus: curat', $files['activ.pdf']->scan_note);
        } finally {
            @unlink($bin);
            @rmdir($dir);
        }
        // o cale care nu este clamscan / clamdscan nu este executată și nu produce un „curat” fals
        config(['fepo.uploads.clamav_path' => '/bin/true']);
        $this->assertSame('not_scanned', app(UploadInspector::class)->antivirus(__FILE__)['status']);
    }

    /* ───────────── administrare ───────────── */

    public function test_file_download_requires_admin_auth_and_is_an_attachment(): void
    {
        $this->rfq([], [$this->file('desen piesă.pdf', $this->pdf())])->assertRedirect(route('quote.sent'));
        $q = QuoteRequest::firstOrFail();
        $f = $q->files()->firstOrFail();
        $url = route('admin.quotes.file', [$q, $f]);

        // vizitator: nicio cale publică spre fișier
        $this->get($url)->assertRedirect(route('admin.login'));
        $this->get($url.'?view=1')->assertRedirect(route('admin.login'));
        $this->assertStringStartsWith(storage_path('app/private').DIRECTORY_SEPARATOR, storage_path('app/private/'.$f->path));
        $this->assertStringNotContainsString(public_path(), storage_path('app/private/'.$f->path));
        // rol fără permisiunea „quotes.files”
        $marketing = User::forceCreate(['name' => 'M', 'email' => 'm@fepo.test', 'password' => bcrypt('x'), 'role' => 'marketing', 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
        $this->actingAs($marketing)->withSession($this->adminSession())->getJson($url)->assertForbidden();

        $res = $this->actingAs($this->admin())->withSession($this->adminSession())->get($url.'?view=1')->assertOk();
        $this->assertStringStartsWith('attachment;', $res->headers->get('Content-Disposition'));
        $this->assertStringContainsString('filename="desen_piesa.pdf"', $res->headers->get('Content-Disposition'));
        $this->assertSame('application/octet-stream', $res->headers->get('Content-Type'));
        $this->assertSame('nosniff', $res->headers->get('X-Content-Type-Options'));
        $this->assertStringContainsString('no-store', $res->headers->get('Cache-Control'));

        // un fișier marcat ca infectat nu se descarcă
        $f->forceFill(['scan_status' => 'infected'])->save();
        // (cerere JSON: pagina HTML de eroare a site-ului nu face obiectul acestui test)
        $this->actingAs(User::where('role', 'admin')->first())->withSession($this->adminSession())->getJson($url)->assertForbidden();
    }

    public function test_admin_list_and_detail_show_new_fields_and_filter_by_project_type(): void
    {
        $this->get('/solicita-oferta?utm_source=linkedin&utm_campaign=matrite')->assertOk();
        $this->rfq(['project_type' => 'matrita', 'company' => 'Matrițe Client SRL', 'operations' => ['ambutisare'], 'die_type' => 'simpla',
            'press_specs' => 'Presă hidraulică', 'vat' => 'RO111', 'position' => 'Tehnolog', 'company_website' => 'client.test', '_idem' => 'rfq-admin-00000000000000001'])
            ->assertRedirect(route('quote.sent'));
        $this->rfq(['project_type' => 'analiza_tehnica', 'company' => 'Analiză Client SRL', 'needs_consulting' => '1', '_idem' => 'rfq-admin-00000000000000002'])
            ->assertRedirect(route('quote.sent'));
        $admin = $this->admin();
        $as = fn () => $this->actingAs($admin)->withSession($this->adminSession());

        $as()->get(route('admin.quotes.index'))->assertOk()->assertSee('Matrițe Client SRL')->assertSee('Analiză Client SRL')->assertSee('linkedin');
        $as()->get(route('admin.quotes.index', ['project_type' => 'matrita']))->assertOk()->assertSee('Matrițe Client SRL')->assertDontSee('Analiză Client SRL');
        $as()->get(route('admin.quotes.index', ['project_type' => 'analiza_tehnica']))->assertOk()->assertSee('Analiză Client SRL')->assertDontSee('Matrițe Client SRL');

        $q = QuoteRequest::where('project_type', 'matrita')->firstOrFail();
        $html = $as()->get(route('admin.quotes.show', $q))->assertOk()->getContent();
        foreach (['Matriță (proiectare și/sau fabricare)', 'Ambutisare', 'Simplă', 'Presă hidraulică', 'RO111', 'Tehnolog', 'client.test', 'linkedin', 'matrite', '/solicita-oferta'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
        $csv = $as()->get(route('admin.quotes.export', ['project_type' => 'matrita']))->assertOk()->streamedContent();
        $this->assertStringContainsString('Matrițe Client SRL', $csv);
        $this->assertStringContainsString('linkedin', $csv);
        $this->assertStringNotContainsString('Analiză Client SRL', $csv);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\MailOutbox;
use App\Models\Offer;
use App\Models\QuoteRequest;
use App\Models\RateCard;
use App\Models\User;
use App\Services\Mail\Outbox;
use App\Services\Offers\Calculator;
use App\Services\Offers\OfferPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Brief §7 și scenariul 3 din §9: ofertă tehnico-financiară cu revizii, aprobări și trimitere o singură dată. */
class OfferTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function user(string $role, string $email, ?array $scope = null): User
    {
        return User::forceCreate(['name' => ucfirst($role).' Test', 'email' => $email, 'password' => bcrypt('x'), 'role' => $role, 'is_active' => true,
            'company_scope' => $scope, 'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);
    }

    private function as(User $u): self
    {
        return $this->actingAs($u)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    private function rates(): array
    {
        return [
            'name' => 'Tarife test', 'hourly' => ['presa' => 50, 'cnc' => 45, 'edm' => 50, 'proiectare' => 40, 'sculerie' => 40, 'control' => 35],
            'zinc_per_kg' => 0.6, 'zinc_min_lot' => 50, 'margin_percent' => 15, 'tool_margin_percent' => 10,
            'materials' => "dc01 | DC01 (EN 10130) | 7,85 | 1,00\ns235 | S235JR (EN 10025-2) | 7.85 | 0.95",
            'transport' => "default = 0.3\nHU = 0.2", 'fx' => "RON = 5\nHUF = 400",
        ];
    }

    private function inputs(array $over = []): array
    {
        return array_replace_recursive([
            'in' => [
                'process' => 'stantare', 'material' => 'dc01', 'thickness_mm' => '2', 'strip_pitch_mm' => '40', 'strip_width_mm' => '60',
                'parts_per_stroke' => '1', 'scrap_percent' => '3', 'cycle_time_s' => '1.2', 'setup_hours' => '2', 'lot_size' => '5000',
                'control_hours_per_lot' => '1', 'packaging_per_piece' => '0.002', 'net_mass_kg' => '0.03', 'zinc' => '1', 'transport_country' => 'hu',
                'tool_design_hours' => '40', 'tool_making_hours' => '160', 'tool_edm_hours' => '12', 'tool_material_cost' => '1500',
                'tool_mode' => 'separat', 'tiers' => '20000, 5000; 50000',
            ],
            'rate_card_id' => RateCard::where('status', 'aprobat')->value('id'), 'currency' => 'EUR', 'locale' => 'de',
            'issuer_company_id' => Company::where('key', 'grup-simex')->value('id'), 'validity_days' => 30,
            'lead_time' => '6 Wochen für das Werkzeug, danach 2 Wochen je Los', 'payment_terms' => '30 Tage netto', 'incoterm' => 'DAP Győr',
        ], $over);
    }

    public function test_rate_cards_are_versioned_and_only_an_admin_approves_them(): void
    {
        $sales = $this->user('sales', 's@test.ro');
        $admin = $this->user('admin', 'a@test.ro');
        $this->assertSame('ciorna', RateCard::first()->status, 'versiunea demonstrativă nu este aprobată');

        $this->as($sales)->post('/admin/tarife')->assertRedirect();
        $card = RateCard::orderByDesc('version')->first();
        $this->assertSame(2, $card->version);
        $this->as($sales)->put('/admin/tarife/'.$card->id, $this->rates())->assertRedirect()->assertSessionHasNoErrors();
        $this->assertEqualsWithDelta(7.85, $card->fresh()->rates['materials']['dc01']['density'], 1e-9);
        $this->as($sales)->post('/admin/tarife/'.$card->id.'/aproba')->assertForbidden();
        $this->as($admin)->post('/admin/tarife/'.$card->id.'/aproba')->assertRedirect();
        $this->assertSame('aprobat', $card->fresh()->status);
        $this->assertSame($card->id, RateCard::current()->id);
        // o versiune aprobată nu se mai modifică
        $this->as($sales)->put('/admin/tarife/'.$card->id, $this->rates())->assertForbidden();
    }

    public function test_calculator_is_deterministic_and_refuses_missing_critical_values(): void
    {
        $card = RateCard::create(['version' => 9, 'name' => 't', 'currency' => 'EUR', 'status' => 'aprobat', 'rates' => [
            'materials' => ['dc01' => ['label' => 'DC01', 'density' => 7.85, 'price_kg' => 1.0]],
            'hourly' => ['presa' => 50, 'proiectare' => 40, 'sculerie' => 40, 'edm' => 50, 'control' => 35],
            'zinc' => ['per_kg' => 0.6, 'min_lot' => 50], 'transport_per_kg' => ['HU' => 0.2], 'margin_percent' => 15, 'tool_margin_percent' => 10, 'fx' => ['RON' => 5],
        ]]);
        $calc = new Calculator;
        $partial = $calc->calculate(['process' => 'stantare', 'material' => 'dc01', 'lot_size' => 1000, 'tiers' => '1000'], $card, 'EUR');
        $this->assertFalse($partial['ok']);
        $this->assertEqualsCanonicalizing(['thickness_mm', 'strip_pitch_mm', 'strip_width_mm', 'parts_per_stroke', 'cycle_time_s', 'setup_hours'], $partial['missing']);

        $in = $this->inputs()['in'];
        $in['transport_country'] = 'HU';
        $a = $calc->calculate($in, $card, 'EUR');
        $this->assertTrue($a['ok']);
        $this->assertSame($a, $calc->calculate($in, $card, 'EUR'));
        // 40 × 60 × 2 mm × 7,85 kg/dm³ = 0,03768 kg; × 1 EUR/kg × 1,03 pierderi
        $this->assertSame(0.0388, $a['tiers'][0]['parts']['material']);
        $this->assertSame([5000, 20000, 50000], array_column($a['tiers'], 'qty'));
        // ștanța e separată: (40×40 + 160×40 + 12×50 + 1500) × 1,10
        $this->assertSame(11110.0, $a['tool']['total']);
        $this->assertSame(0.0, $a['tiers'][0]['parts']['tool']);
        // aceeași piesă, monedă diferită: exact cursul versiunii
        $ron = $calc->calculate($in, $card, 'RON');
        $this->assertSame(round($a['tool']['total'] * 5, 2), $ron['tool']['total']);
        // amortizată: costul ștanței intră în preț și cere cantitatea de amortizare
        $am = $calc->calculate(['tool_mode' => 'amortizat'] + $in, $card, 'EUR');
        $this->assertContains('tool_amortization_qty', $am['missing']);
        $am = $calc->calculate(['tool_mode' => 'amortizat', 'tool_amortization_qty' => 100000] + $in, $card, 'EUR');
        $this->assertGreaterThan($a['tiers'][0]['price'], $am['tiers'][0]['price']);
    }

    /** Scenariul 3: cerere incompletă → clarificare în limba clientului → tarife → revizia 2 cu ștanță separată; R1 rămâne în istoric. */
    public function test_incomplete_request_clarification_and_revision_two_with_separate_tool_cost(): void
    {
        $simex = Company::where('key', 'grup-simex')->value('id');
        $engineer = $this->user('engineer', 'ing@test.ro', [$simex]);
        $sales = $this->user('sales', 'vanzari@test.ro', [$simex]);
        $admin = $this->user('admin', 'admin@test.ro');
        $this->as($admin)->post('/admin/tarife');
        $card = RateCard::orderByDesc('version')->first();
        $this->as($admin)->put('/admin/tarife/'.$card->id, $this->rates());
        $this->as($admin)->post('/admin/tarife/'.$card->id.'/aproba');

        // cererea vine în germană, fără material, grosime, volume și desen
        $this->post('/solicita-oferta', [
            '_t' => Crypt::encryptString((string) (time() - 10)), '_idem' => (string) Str::uuid(), '_locale' => 'de', 'entry' => 'desen',
            'process' => 'stantare_progresiva', 'name' => 'Anna Huber', 'company' => 'Huber Metall GmbH', 'email' => 'anna@huber.example',
            'description' => 'Halter mit zwei Bohrungen.', 'delivery_country' => 'HU', 'privacy' => '1',
        ])->assertRedirect();
        $q = QuoteRequest::firstOrFail();
        $this->assertSame($simex, $q->company_id);

        // inginerul cere clarificări; emailul pleacă în germană
        $page = $this->as($engineer)->get('/admin/cereri/'.$q->id)->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/value="material" checked/', $page);
        $this->as($engineer)->post('/admin/cereri/'.$q->id.'/clarificare', ['questions' => ['material', 'thickness', 'annual_volume', 'drawing']])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('info_necesare', $q->fresh()->status);
        $mail = MailOutbox::where('template', 'client_clarification')->firstOrFail();
        $this->assertSame('Wir benötigen einige Angaben zu Ihrer Anfrage '.$q->reference, $mail->subject);
        $html = app(Outbox::class)->render($mail);
        $this->assertStringContainsString('Welchen Werkstoff verwenden Sie', $html);
        $this->assertStringContainsString('3D-Modell (STEP)', $html);

        // R1: fără date suficiente nu se poate aproba
        $this->as($engineer)->post('/admin/cereri/'.$q->id.'/oferte')->assertRedirect();
        $r1 = Offer::firstOrFail();
        $this->assertSame(1, $r1->revision);
        $this->assertSame('de', $r1->locale);
        $this->assertFalse($r1->result['ok']);
        $this->as($engineer)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/aprobare-tehnica")->assertSessionHasErrors('offer');

        // clientul a răspuns; inginerul completează ipotezele și le validează
        $this->as($engineer)->put("/admin/cereri/{$q->id}/oferte/{$r1->id}", $this->inputs())->assertSessionHasNoErrors();
        $r1->refresh();
        $this->assertTrue($r1->result['ok'], json_encode($r1->result));
        $this->assertSame('HU', $r1->inputs['transport_country']);
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/aprobare-tehnica")->assertForbidden();
        $this->as($engineer)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/aprobare-tehnica")->assertSessionHasNoErrors();
        // o schimbare de ipoteză anulează validarea
        $this->as($engineer)->put("/admin/cereri/{$q->id}/oferte/{$r1->id}", $this->inputs(['in' => ['cycle_time_s' => '1.5']]));
        $this->assertNull($r1->fresh()->engineer_approved_at);
        $this->as($engineer)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/aprobare-tehnica");
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/aprobare-comerciala")->assertSessionHasNoErrors();
        $r1->refresh();
        $this->assertSame('aprobata', $r1->status);
        $this->assertStringStartsWith('%PDF', file_get_contents(storage_path('app/private/'.$r1->pdf_path)));

        // trimitere: a doua apelare nu mai trimite nimic
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/trimite")->assertSessionHasNoErrors();
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r1->id}/trimite")->assertSessionHas('status', 'Oferta fusese deja trimisă; nu s-a trimis încă o dată.');
        $this->assertSame(1, MailOutbox::where('template', 'client_offer')->count());
        $this->assertSame('oferta_trimisa', $q->fresh()->status);
        $offerMail = MailOutbox::where('template', 'client_offer')->first();
        $this->assertSame('Angebot '.$q->reference.'-R1', $offerMail->subject);
        $this->assertSame($r1->pdf_path, $offerMail->payload['attach']);

        // R2: ștanța se recalculează, costul ei rămâne separat de prețul pe piesă
        $this->as($engineer)->post('/admin/cereri/'.$q->id.'/oferte')->assertRedirect();
        $r2 = Offer::where('revision', 2)->firstOrFail();
        $this->assertSame('ciorna', $r2->status);
        $this->as($engineer)->put("/admin/cereri/{$q->id}/oferte/{$r2->id}", $this->inputs(['in' => ['cycle_time_s' => '1.5', 'tool_making_hours' => '120']]));
        $this->as($engineer)->post("/admin/cereri/{$q->id}/oferte/{$r2->id}/aprobare-tehnica");
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r2->id}/aprobare-comerciala");
        $this->as($sales)->post("/admin/cereri/{$q->id}/oferte/{$r2->id}/trimite")->assertSessionHasNoErrors();
        $r2->refresh();
        $this->assertSame('trimisa', $r2->status);
        $this->assertSame('separat', $r2->result['tool']['mode']);
        $this->assertLessThan($r1->result['tool']['total'], $r2->result['tool']['total']);
        $this->assertEquals(0, $r2->result['tiers'][0]['parts']['tool']);
        $this->assertSame('inlocuita', $r1->fresh()->status, 'R1 rămâne în istoric, marcată ca înlocuită');
        $this->assertTrue(is_file(storage_path('app/private/'.$r1->pdf_path)));
        $this->assertSame(2, MailOutbox::where('template', 'client_offer')->count());
        $this->assertStringContainsString('Diese Revision ersetzt', app(Outbox::class)->render(MailOutbox::where('template', 'client_offer')->latest('id')->first()));

        // PDF-ul R2 în germană: ștanță separată și prețuri pe trepte
        $pdfHtml = $this->renderPdfHtml($r2);
        $this->assertStringContainsString('Revision 2', $pdfHtml);
        $this->assertStringContainsString('Konstruktion und Bau des Werkzeugs, einmalige Kosten', $pdfHtml);
        $this->assertStringContainsString('Das Werkzeug wird einmalig berechnet', $pdfHtml);
        $this->assertStringContainsString('DAP Győr', $pdfHtml);

        // istoricul și accesul între companii
        $this->as($sales)->get('/admin/cereri/'.$q->id)->assertOk()->assertSee($q->reference.'-R1')->assertSee($q->reference.'-R2');
        $zinc = $this->user('sales', 'zinc@test.ro', [Company::where('key', 'elgarom')->value('id')]);
        $this->as($zinc)->get("/admin/cereri/{$q->id}/oferte/{$r2->id}")->assertNotFound();
        $this->as($zinc)->get("/admin/cereri/{$q->id}/oferte/{$r2->id}/pdf")->assertNotFound();
        $this->as($zinc)->get('/admin/oferte')->assertOk()->assertDontSee($q->reference);
    }

    public function test_offer_pdf_renders_bulgarian_and_hungarian_text(): void
    {
        $card = RateCard::create(['version' => 9, 'name' => 't', 'currency' => 'EUR', 'status' => 'aprobat', 'rates' => [
            'materials' => ['dc01' => ['label' => 'DC01', 'density' => 7.85, 'price_kg' => 1.0]], 'hourly' => ['presa' => 50, 'control' => 35],
            'zinc' => ['per_kg' => 0.6, 'min_lot' => 50], 'transport_per_kg' => [], 'margin_percent' => 15, 'tool_margin_percent' => 10, 'fx' => [],
        ]]);
        $q = QuoteRequest::createWithReference(['name' => 'Ivan', 'email' => 'i@x.example', 'locale' => 'bg', 'kind' => 'oferta']);
        $in = $this->inputs()['in'];
        unset($in['transport_country']);
        foreach (['bg' => 'Техническо-търговска оферта', 'hu' => 'Műszaki-kereskedelmi ajánlat'] as $loc => $title) {
            $o = Offer::create(['quote_request_id' => $q->id, 'revision' => $loc === 'bg' ? 1 : 2, 'locale' => $loc, 'currency' => 'EUR', 'rate_card_id' => $card->id, 'inputs' => $in, 'lead_time' => '4']);
            $o->result = (new Calculator)->calculate($in, $card, 'EUR');
            $o->save();
            $this->assertStringContainsString($title, $this->renderPdfHtml($o));
            $pdf = app(OfferPdf::class)->render($o, draft: true);
            $this->assertStringStartsWith('%PDF', $pdf);
            $this->assertStringContainsString('DejaVuSans', $pdf, 'fontul cu chirilice și diacritice este inclus');
        }
    }

    private function renderPdfHtml(Offer $o): string
    {
        $prev = app()->getLocale();
        app()->setLocale($o->locale);
        try {
            return view('pdf.offer', ['o' => $o->fresh(), 'draft' => false])->render();
        } finally {
            app()->setLocale($prev);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Offer;
use App\Models\QuoteRequest;
use App\Models\RateCard;
use App\Services\Mail\Outbox;
use App\Services\Offers\Calculator;
use App\Services\Offers\Clarifications;
use App\Services\Offers\OfferPdf;
use App\Services\Offers\OfferService;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class OffersController extends Controller
{
    public function __construct(private OfferService $offers) {}

    /** Ofertele urmează vizibilitatea cererii: un utilizator limitat la o companie nu vede ofertele altora. */
    private function authorizeQuote(Request $request, QuoteRequest $quote, ?Offer $offer = null): void
    {
        abort_unless(QuoteRequest::whereKey($quote->id)->visibleTo($request->user())->exists(), 404);
        abort_if($offer && $offer->quote_request_id !== $quote->id, 404);
    }

    private function run(\Closure $fn, string $ok)
    {
        try {
            $fn();
        } catch (RuntimeException $e) {
            return back()->withErrors(['offer' => $e->getMessage()])->withInput();
        }

        return back()->with('status', $ok);
    }

    public function index(Request $request)
    {
        $q = Offer::query()->with(['quote', 'issuer'])->whereHas('quote', fn ($w) => $w->visibleTo($request->user()))->latest('updated_at');
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }

        return view('admin.offers.index', ['items' => $q->paginate(30)->withQueryString()]);
    }

    public function store(Request $request, QuoteRequest $quote)
    {
        $this->authorizeQuote($request, $quote);
        try {
            $offer = $this->offers->newRevision($quote, $request->user());
        } catch (RuntimeException $e) {
            return back()->withErrors(['offer' => $e->getMessage()]);
        }

        return redirect()->route('admin.offers.edit', [$quote, $offer])->with('status', 'Revizia '.$offer->revision.' a fost creată.');
    }

    public function edit(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);

        return view('admin.offers.edit', [
            'q' => $quote->load('files'),
            'o' => $offer->load(['rateCard', 'issuer', 'engineerApprover', 'salesApprover']),
            'history' => $quote->offers()->get(),
            'companies' => Company::orderBy('sort')->get(),
            'cards' => RateCard::where('status', 'aprobat')->orderByDesc('version')->get(),
            'suggested' => Clarifications::suggest($quote, $offer),
        ]);
    }

    public function update(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);
        $num = ['nullable', 'numeric', 'min:0', 'max:100000000'];
        $d = $request->validate([
            'in.process' => ['nullable', Rule::in(array_keys(Calculator::PROCESSES))],
            'in.material' => ['nullable', 'string', 'max:40'],
            'in.thickness_mm' => $num, 'in.strip_pitch_mm' => $num, 'in.strip_width_mm' => $num,
            'in.parts_per_stroke' => ['nullable', 'integer', 'min:1', 'max:64'],
            'in.gross_mass_kg' => $num, 'in.net_mass_kg' => $num,
            'in.scrap_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'in.cycle_time_s' => $num, 'in.setup_hours' => $num,
            'in.lot_size' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'in.control_hours_per_lot' => $num, 'in.packaging_per_piece' => $num,
            'in.zinc' => ['nullable', 'boolean'],
            'in.transport_country' => ['nullable', 'string', 'size:2', 'alpha'],
            'in.tool_design_hours' => $num, 'in.tool_making_hours' => $num, 'in.tool_edm_hours' => $num, 'in.tool_material_cost' => $num,
            'in.tool_mode' => ['nullable', Rule::in(array_keys(Calculator::TOOL_MODES))],
            'in.tool_amortization_qty' => ['nullable', 'integer', 'min:1', 'max:100000000'],
            'in.tiers' => ['nullable', 'string', 'max:200', 'regex:/^[\d\s,;.]*$/'],
            'in.margin_percent' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'rate_card_id' => ['required', Rule::exists('rate_cards', 'id')->where('status', 'aprobat')],
            'currency' => ['required', Rule::in(Offer::CURRENCIES)],
            'locale' => ['required', Rule::in(array_keys(Locales::all()))],
            'issuer_company_id' => ['nullable', Rule::exists('companies', 'id')],
            'validity_days' => ['required', 'integer', 'min:1', 'max:365'],
            'lead_time' => ['nullable', 'string', 'max:190'],
            'payment_terms' => ['nullable', 'string', 'max:190'],
            'incoterm' => ['nullable', 'string', 'max:60'],
            'client_notes' => ['nullable', 'string', 'max:3000'],
            'internal_notes' => ['nullable', 'string', 'max:3000'],
        ]);
        $in = $d['in'] ?? [];
        $in['zinc'] = $request->boolean('in.zinc');
        $in['transport_country'] = strtoupper((string) ($in['transport_country'] ?? ''));
        $in['tiers'] = implode(', ', Calculator::tiers($in));
        $in = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $in);
        unset($d['in']);

        return $this->run(fn () => $this->offers->update($offer, $d + ['inputs' => $in], $request->user()), 'Ipotezele au fost salvate și oferta a fost recalculată.');
    }

    public function approveTechnical(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);

        return $this->run(fn () => $this->offers->approveTechnical($offer, $request->user()), 'Ipotezele tehnice au fost validate.');
    }

    public function approveCommercial(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);

        return $this->run(fn () => $this->offers->approveCommercial($offer, $request->user()), 'Oferta a fost aprobată; PDF-ul final este gata.');
    }

    public function reopen(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);

        return $this->run(fn () => $this->offers->reopen($offer, $request->user()), 'Revizia a fost redeschisă.');
    }

    public function send(Request $request, QuoteRequest $quote, Offer $offer)
    {
        $this->authorizeQuote($request, $quote, $offer);
        try {
            $sent = $this->offers->send($offer, $request->user());
        } catch (RuntimeException $e) {
            return back()->withErrors(['offer' => $e->getMessage()]);
        }
        if ($sent) {
            // Trimiterea efectivă după răspuns; dacă SMTP cade, outbox-ul reîncearcă.
            app()->terminating(fn () => app(Outbox::class)->sendFor('quote', $quote->id));
        }

        return back()->with('status', $sent ? 'Oferta a fost pusă la trimitere către '.$quote->email.'.' : 'Oferta fusese deja trimisă; nu s-a trimis încă o dată.');
    }

    public function pdf(Request $request, QuoteRequest $quote, Offer $offer, OfferPdf $pdf)
    {
        $this->authorizeQuote($request, $quote, $offer);
        AuditLog::record('oferta.pdf_descarcat', $offer, ['revizie' => $offer->revision]);
        $name = $offer->number().($offer->pdf_path ? '' : '-ciorna').'.pdf';
        $bytes = $offer->pdf_path && is_file($p = storage_path('app/private/'.$offer->pdf_path))
            ? file_get_contents($p)
            : $pdf->render($offer, draft: true);

        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function clarify(Request $request, QuoteRequest $quote)
    {
        $this->authorizeQuote($request, $quote);
        $d = $request->validate([
            'questions' => ['array'], 'questions.*' => [Rule::in(array_keys(Clarifications::QUESTIONS))],
            'text' => ['nullable', 'string', 'max:2000'],
        ]);
        $r = $this->run(fn () => $this->offers->requestClarification($quote, $d['questions'] ?? [], $d['text'] ?? null, $request->user()), 'Cererea de clarificare a fost pusă la trimitere, în limba clientului.');
        app()->terminating(fn () => app(Outbox::class)->sendFor('quote', $quote->id));

        return $r;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Services\Mail\Outbox;
use App\Services\QuoteService;
use App\Services\UploadInspector;
use App\Support\FormGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

use function Illuminate\Support\defer;

class QuoteController extends Controller
{
    public function __construct(private QuoteService $quotes, private UploadInspector $inspector) {}

    private function useLocale(Request $request): void
    {
        $loc = (string) $request->input('_locale');
        if (\App\Support\Locales::isEnabled($loc)) {
            app()->setLocale($loc);
        }
    }

    public function store(Request $request)
    {
        $this->useLocale($request);
        // Random key for the temporary upload folder, kept in the session (survives session id regeneration).
        $sid = $request->session()->get('quote_stash_key') ?? tap(bin2hex(random_bytes(16)), fn ($k) => $request->session()->put('quote_stash_key', $k));
        $back = fn () => redirect()->to(page_url('solicita-oferta').'#formular')->withInput($request->except(['files', '_t', 'website']));

        // Idempotență: același formular trimis de două ori (dublu clic, reîncărcare, „înapoi” și retrimitere)
        // nu creează o a doua cerere, ci duce la confirmarea celei existente.
        $idem = (string) $request->input('_idem');
        $idem = preg_match('/^[A-Za-z0-9\-]{20,64}$/', $idem) ? $idem : null;
        if ($idem && ($existing = QuoteRequest::where('idempotency_key', $idem)->first())) {
            return $this->confirmed($request, $existing);
        }

        if ($reason = FormGuard::check($request, 'description')) {
            return $back()->with('quote_failed', $reason);
        }
        $key = 'quote:'.FormGuard::ipHash($request);
        if (RateLimiter::tooManyAttempts($key, 6)) {
            $min = (int) ceil(RateLimiter::availableIn($key) / 60);

            return $back()->with('quote_failed', __('Ați trimis mai multe cereri într-un timp scurt. Încercați din nou peste :min minute sau sunați-ne.', ['min' => $min]));
        }

        $exts = config('fepo.uploads.quote_extensions');
        $maxKb = config('fepo.uploads.quote_max_kb');
        $stash = $request->session()->get('quote_stash', []);
        $maxFiles = config('fepo.uploads.quote_max_files') - count($stash);

        $v = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'city' => ['nullable', 'string', 'max:120'],
            'delivery_country' => ['nullable', 'in:'.implode(',', config('fepo.delivery_countries'))],
            'entry' => ['required', 'in:'.implode(',', array_keys(QuoteRequest::ENTRIES))],
            'part_type' => ['nullable', 'in:'.implode(',', array_keys(QuoteRequest::PART_TYPES))],
            'application' => ['nullable', 'string', 'max:190'],
            'material' => ['nullable', 'string', 'max:80'],
            'thickness' => ['nullable', 'string', 'max:60'],
            'process' => ['nullable', 'in:'.implode(',', array_keys(QuoteRequest::PROCESSES))],
            'finish' => ['nullable', 'in:'.implode(',', array_keys(QuoteRequest::FINISHES))],
            'description' => ['required', 'string', 'min:10', 'max:6000'],
            'quantity' => ['nullable', 'string', 'max:60'],
            'annual_volume' => ['nullable', 'string', 'max:60'],
            'lot_size' => ['nullable', 'string', 'max:60'],
            'weight' => ['nullable', 'string', 'max:60'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'tolerances' => ['nullable', 'string', 'max:500'],
            'drawing_after_nda' => ['nullable', 'boolean'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today', 'before:+5 years'],
            'deadline_note' => ['nullable', 'string', 'max:120'],
            'files' => ['nullable', 'array', 'max:'.max(0, $maxFiles)],
            'files.*' => ['file', 'max:'.$maxKb],
            'privacy' => ['accepted'],
            'marketing' => ['nullable', 'boolean'],
            'source' => ['nullable', 'in:formular,asistent_ai'],
        ], [
            'name.required' => __('Completați numele.'),
            'email.required' => __('Completați adresa de email.'),
            'email.email' => __('Adresa de email nu pare validă.'),
            'phone.regex' => __('Numărul de telefon poate conține doar cifre, spații și + ( ) - . /'),
            'entry.required' => __('Alegeți dacă aveți un desen sau aveți nevoie de proiectare.'),
            'description.required' => __('Descrieți pe scurt piesa și cerințele.'),
            'description.min' => __('Descrierea trebuie să aibă cel puțin 10 caractere.'),
            'deadline.after_or_equal' => __('Termenul dorit nu poate fi în trecut.'),
            'files.max' => __('Puteți atașa cel mult :n fișiere în total.', ['n' => config('fepo.uploads.quote_max_files')]),
            'files.*.max' => __('Fiecare fișier poate avea cel mult :mb MB.', ['mb' => round($maxKb / 1024)]),
            'privacy.accepted' => __('Pentru a trimite cererea, confirmați că ați citit Politica de confidențialitate.'),
        ]);

        $files = array_values(array_filter((array) $request->file('files', [])));
        $v->after(function ($validator) use ($files, $exts) {
            foreach ($files as $i => $f) {
                if ($p = $this->inspector->problem($f, $exts)) {
                    $validator->errors()->add('files.'.$i, $p);
                }
            }
        });

        if ($v->fails()) {
            $stash = array_merge($stash, $this->quotes->stash($sid, array_filter($files, fn ($f) => ! $this->inspector->problem($f, $exts) && $f->getSize() <= $maxKb * 1024)));
            $request->session()->put('quote_stash', array_slice($stash, 0, config('fepo.uploads.quote_max_files')));

            return $back()->withErrors($v, 'oferta');
        }
        RateLimiter::hit($key, 3600);

        $data = $v->validated();
        $process = $data['process'] ?? 'nu_stiu';
        // O cerere doar pentru zincarea unor piese existente este o cerere de zincare, oricum ar fi bifat procesul.
        if (($data['part_type'] ?? null) === 'piese_de_zincat' && in_array($process, ['nu_stiu', 'zincare_electrolitica'], true)) {
            $process = 'zincare_electrolitica';
        }
        $technology = \App\Models\Technology::byProcess($process);
        $finish = $data['finish'] ?? null;
        try {
            $quote = $this->quotes->create([
                'kind' => 'oferta', 'entry' => $data['entry'], 'idempotency_key' => $idem,
                'name' => $data['name'], 'company' => $data['company'] ?? null, 'email' => $data['email'],
                'phone' => $data['phone'] ?? null, 'city' => $data['city'] ?? null, 'delivery_country' => $data['delivery_country'] ?? null,
                'part_type' => $data['part_type'] ?? null, 'application' => $data['application'] ?? null,
                'material' => $data['material'] ?? null, 'thickness' => $data['thickness'] ?? null,
                'process' => $process, 'technology_id' => $technology?->id, 'finish' => $finish,
                'needs_recommendation' => $process === 'nu_stiu' || $finish === 'recomandare',
                'drawing_after_nda' => (bool) ($data['drawing_after_nda'] ?? false),
                'description' => $data['description'], 'quantity' => $data['quantity'] ?? null,
                'annual_volume' => $data['annual_volume'] ?? null, 'lot_size' => $data['lot_size'] ?? null, 'weight' => $data['weight'] ?? null,
                'dimensions' => $data['dimensions'] ?? null, 'tolerances' => $data['tolerances'] ?? null,
                'deadline' => $data['deadline'] ?? null, 'deadline_note' => $data['deadline_note'] ?? null,
                'marketing_consent' => (bool) ($data['marketing'] ?? false), 'privacy_accepted_at' => now(),
                'source' => $data['source'] ?? 'formular', 'ip_hash' => FormGuard::ipHash($request),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255), 'locale' => app()->getLocale(),
                'meta' => ['policy_version' => (int) setting('cookies.policy_version', 1)],
            ], $files, $stash, $sid);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Două trimiteri simultane cu aceeași cheie: a doua găsește cererea creată de prima.
            if ($idem && ($existing = QuoteRequest::where('idempotency_key', $idem)->first())) {
                return $this->confirmed($request, $existing);
            }
            report($e);

            return $back()->with('quote_failed', __('Cererea nu a putut fi salvată din cauza unei erori tehnice și NU a fost trimisă. Datele completate au fost păstrate – încercați din nou peste câteva minute sau sunați la :phone.', ['phone' => setting('company.phones', [])[0]['number'] ?? '']));
        } catch (\Throwable $e) {
            report($e);

            return $back()->with('quote_failed', __('Cererea nu a putut fi salvată din cauza unei erori tehnice și NU a fost trimisă. Datele completate au fost păstrate – încercați din nou peste câteva minute sau sunați la :phone.', ['phone' => setting('company.phones', [])[0]['number'] ?? '']));
        }

        $request->session()->forget(['quote_stash', 'quote_stash_key']);
        if ($quote->source === 'asistent_ai' && ($pid = $request->session()->get('ai.conversation'))) {
            \App\Models\AiConversation::where('public_id', $pid)->update(['led_to_quote' => true]);
        }
        $this->quotes->clearStash($sid);
        defer(fn () => app(Outbox::class)->sendFor('quote', $quote->id));

        return $this->confirmed($request, $quote);
    }

    private function confirmed(Request $request, QuoteRequest $quote)
    {

        return redirect()->to(lroute('quote.sent', [], $quote->locale))->with('quote_ref', $quote->reference)->with('quote_kind', 'oferta');
    }

    public function message(Request $request)
    {
        $this->useLocale($request);
        $back = fn () => redirect()->to(url()->previous().'#mesaj')->withInput($request->except(['_t', 'website']));
        if ($reason = FormGuard::check($request, 'message')) {
            return $back()->withErrors(['message' => $reason], 'mesaj');
        }
        $key = 'msg:'.FormGuard::ipHash($request);
        if (RateLimiter::tooManyAttempts($key, 8)) {
            return $back()->withErrors(['message' => __('Prea multe mesaje într-un timp scurt. Încercați din nou mai târziu sau sunați-ne.')], 'mesaj');
        }
        $v = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'privacy' => ['accepted'],
        ], [
            'name.required' => __('Completați numele.'), 'email.required' => __('Completați adresa de email.'),
            'email.email' => __('Adresa de email nu pare validă.'), 'message.required' => __('Scrieți mesajul.'),
            'message.min' => __('Mesajul trebuie să aibă cel puțin 10 caractere.'),
            'privacy.accepted' => __('Confirmați că ați citit Politica de confidențialitate.'),
        ]);
        if ($v->fails()) {
            return $back()->withErrors($v, 'mesaj');
        }
        RateLimiter::hit($key, 3600);
        $d = $v->validated();
        try {
            $quote = $this->quotes->create([
                'kind' => 'contact', 'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null,
                'description' => $d['message'], 'privacy_accepted_at' => now(), 'source' => 'formular_scurt',
                'ip_hash' => FormGuard::ipHash($request), 'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                'locale' => app()->getLocale(),
            ], [], [], $request->session()->getId());
        } catch (\Throwable $e) {
            report($e);

            return $back()->withErrors(['message' => __('Mesajul nu a putut fi salvat și NU a fost trimis. Încercați din nou sau sunați-ne.')], 'mesaj');
        }
        defer(fn () => app(Outbox::class)->sendFor('quote', $quote->id));

        return redirect()->to(lroute('quote.sent'))->with('quote_ref', $quote->reference)->with('quote_kind', 'contact');
    }

    public function sent(Request $request)
    {
        $ref = $request->session()->get('quote_ref');

        return response()->view('pages.quote-sent', [
            'ref' => $ref,
            'kind' => $request->session()->get('quote_kind', 'oferta'),
            'mailQueued' => true,
            'metaTitle' => __('Cerere înregistrată').' | '.setting('seo.site_name', 'ARGENTO GROUP'),
            'noindex' => true,
        ]);
    }
}

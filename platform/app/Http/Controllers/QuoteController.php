<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CaptureAttribution;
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

    /** Câmpurile fiecărui pas al configuratorului; folosit și de formular pentru a deschide pasul cu prima eroare. */
    public const STEP_FIELDS = [
        1 => ['project_type'],
        2 => ['needs_consulting', 'part_name', 'description', 'material', 'thickness', 'dimensions', 'tolerances', 'quantity', 'annual_volume',
            'operations', 'die_type', 'press_specs', 'deadline', 'deadline_note', 'special_requirements'],
        3 => ['files', 'drawing_after_nda'],
        4 => ['company', 'vat', 'country', 'city', 'name', 'position', 'email', 'phone', 'company_website', 'message', 'privacy', 'marketing'],
    ];

    public function store(Request $request)
    {
        $this->useLocale($request);
        // Random key for the temporary upload folder, kept in the session (survives session id regeneration).
        $sid = $request->session()->get('quote_stash_key') ?? tap(bin2hex(random_bytes(16)), fn ($k) => $request->session()->put('quote_stash_key', $k));
        // "website" is the honeypot; the visitor's real site is "company_website".
        $back = fn () => redirect()->to(page_url('solicita-oferta').'#formular')->withInput($request->except(['files', '_t', 'website', 'stash_remove']));

        // Idempotență: același formular trimis de două ori (dublu clic, reîncărcare, „înapoi” și retrimitere)
        // nu creează o a doua cerere, ci duce la confirmarea celei existente.
        $idem = (string) $request->input('_idem');
        $idem = preg_match('/^[A-Za-z0-9\-]{20,64}$/', $idem) ? $idem : null;
        if ($idem && ($existing = QuoteRequest::where('idempotency_key', $idem)->first())) {
            return $this->confirmed($request, $existing);
        }

        if ($reason = FormGuard::check($request, 'description', 'special_requirements', 'press_specs', 'message')) {
            return $back()->with('quote_failed', $reason);
        }
        $key = 'quote:'.FormGuard::ipHash($request);
        if (RateLimiter::tooManyAttempts($key, 6)) {
            $min = (int) ceil(RateLimiter::availableIn($key) / 60);

            return $back()->with('quote_failed', __('Ați trimis mai multe cereri într-un timp scurt. Încercați din nou peste :min minute sau sunați-ne.', ['min' => $min]));
        }

        $exts = config('fepo.uploads.quote_extensions');
        $maxKb = (int) config('fepo.uploads.quote_max_kb');
        $totalKb = (int) config('fepo.uploads.quote_total_max_kb', $maxKb * 3);
        $limit = (int) config('fepo.uploads.quote_max_files');
        // Fișierele păstrate de la o trimitere anterioară cu erori; vizitatorul le poate elimina.
        $remove = array_filter((array) $request->input('stash_remove', []), 'is_string');
        $stash = array_values(array_filter((array) $request->session()->get('quote_stash', []), fn ($f) => ! in_array($f['token'] ?? '', $remove, true)));
        $request->session()->put('quote_stash', $stash);
        $maxFiles = $limit - count($stash);
        $consulting = $request->boolean('needs_consulting');

        $v = Validator::make($request->all(), [
            'project_type' => ['required', 'in:'.implode(',', array_keys(QuoteRequest::PROJECT_TYPES))],
            'needs_consulting' => ['nullable', 'boolean'],
            'part_name' => ['nullable', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:6000'],
            'material' => [$consulting ? 'nullable' : 'required', 'string', 'max:80'],
            'thickness' => ['nullable', 'string', 'max:60'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'tolerances' => ['nullable', 'string', 'max:500'],
            'quantity' => ['nullable', 'string', 'max:60'],
            'annual_volume' => ['nullable', 'string', 'max:60'],
            'operations' => ['nullable', 'array', 'max:'.count(QuoteRequest::OPERATIONS)],
            'operations.*' => ['string', 'distinct', 'in:'.implode(',', array_keys(QuoteRequest::OPERATIONS))],
            'die_type' => ['nullable', 'in:'.implode(',', array_keys(QuoteRequest::DIE_TYPES))],
            'press_specs' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today', 'before:+5 years'],
            'deadline_note' => ['nullable', 'string', 'max:120'],
            'special_requirements' => ['nullable', 'string', 'max:4000'],
            'drawing_after_nda' => ['nullable', 'boolean'],
            'files' => ['nullable', 'array', 'max:'.max(0, $maxFiles)],
            'files.*' => ['file', 'max:'.$maxKb],
            'company' => ['required', 'string', 'min:2', 'max:160'],
            'vat' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9][A-Za-z0-9 .\-\/]{1,39}$/'],
            'country' => ['nullable', 'in:'.implode(',', config('fepo.delivery_countries'))],
            'city' => ['nullable', 'string', 'max:120'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'position' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\/.\s\-]{6,40}$/'],
            'company_website' => ['nullable', 'string', 'max:190', 'regex:/^(https?:\/\/)?([a-z0-9]([a-z0-9\-]*[a-z0-9])?\.)+[a-z]{2,24}(:\d{2,5})?(\/[^\s<>"\']*)?$/i'],
            'message' => ['nullable', 'string', 'max:4000'],
            'privacy' => ['accepted'],
            'marketing' => ['nullable', 'boolean'],
            'source' => ['nullable', 'in:rfq,asistent_ai'],
        ], [
            'project_type.required' => __('Alegeți tipul proiectului.'),
            'project_type.in' => __('Alegeți tipul proiectului.'),
            'material.required' => __('Indicați materialul sau bifați „Nu cunosc toate detaliile”.'),
            'operations.*.in' => __('Tipul operațiunii ales nu este valid.'),
            'die_type.in' => __('Tipul ștanței ales nu este valid.'),
            'deadline.date' => __('Termenul estimat nu este o dată validă.'),
            'deadline.after_or_equal' => __('Termenul estimat nu poate fi în trecut.'),
            'deadline.before' => __('Termenul estimat este prea îndepărtat.'),
            'files.max' => __('Puteți atașa cel mult :n fișiere în total.', ['n' => $limit]),
            'files.*.max' => __('Fiecare fișier poate avea cel mult :mb MB.', ['mb' => round($maxKb / 1024)]),
            'files.*.file' => __('Un fișier nu a fost încărcat complet. Încercați din nou.'),
            'files.*.uploaded' => __('Un fișier nu a putut fi încărcat (probabil este prea mare). Încercați din nou.'),
            'company.required' => __('Completați denumirea companiei.'),
            'company.min' => __('Completați denumirea companiei.'),
            'vat.regex' => __('CUI / codul de TVA poate conține doar litere, cifre, spații și . - /'),
            'country.in' => __('Alegeți țara din listă.'),
            'name.required' => __('Completați persoana de contact.'),
            'name.min' => __('Completați persoana de contact.'),
            'email.required' => __('Completați adresa de email.'),
            'email.email' => __('Adresa de email nu pare validă.'),
            'phone.regex' => __('Numărul de telefon poate conține doar cifre, spații și + ( ) - . /'),
            'company_website.regex' => __('Adresa site-ului nu pare validă (exemplu: www.companie.ro).'),
            'privacy.accepted' => __('Pentru a trimite cererea, confirmați că ați citit Politica de confidențialitate.'),
        ]);

        $files = array_values(array_filter((array) $request->file('files', [])));
        // Verificarea de conținut (și antivirusul, dacă există) rulează o singură dată pe fișier.
        $problems = [];
        foreach ($files as $i => $f) {
            $problems[$i] = $f instanceof \Illuminate\Http\UploadedFile ? $this->inspector->problem($f, $exts) : __('Un fișier nu a fost încărcat complet. Încercați din nou.');
        }
        $v->after(function ($validator) use ($request, $files, $problems, $stash, $totalKb, $consulting) {
            if (! $consulting && trim((string) $request->input('part_name')) === '' && trim((string) $request->input('description')) === '') {
                $validator->errors()->add('part_name', __('Indicați denumirea piesei sau o scurtă descriere – ori bifați „Nu cunosc toate detaliile”.'));
            }
            $bytes = array_sum(array_column($stash, 'size'));
            foreach ($files as $i => $f) {
                if ($problems[$i]) {
                    $validator->errors()->add('files.'.$i, $problems[$i]);
                } else {
                    $bytes += (int) $f->getSize();
                }
            }
            if ($bytes > $totalKb * 1024) {
                $validator->errors()->add('files', __('Fișierele depășesc împreună :mb MB. Trimiteți mai puține fișiere sau o arhivă mai mică.', ['mb' => round($totalKb / 1024)]));
            }
        });

        if ($v->fails()) {
            // Fișierele valide sunt păstrate, ca vizitatorul să nu le încarce din nou.
            $room = max(0, $limit - count($stash));
            $bytes = array_sum(array_column($stash, 'size'));
            $keep = [];
            foreach ($files as $i => $f) {
                if ($problems[$i] || count($keep) >= $room || $f->getSize() > $maxKb * 1024 || $bytes + $f->getSize() > $totalKb * 1024) {
                    continue;
                }
                $bytes += (int) $f->getSize();
                $keep[] = $f;
            }
            $stash = array_merge($stash, $this->quotes->stash($sid, $keep));
            $request->session()->put('quote_stash', array_slice($stash, 0, $limit));

            return $back()->withErrors($v, 'oferta');
        }
        RateLimiter::hit($key, 3600);

        $data = $v->validated();
        $str = fn (string $k) => isset($data[$k]) && trim((string) $data[$k]) !== '' ? trim((string) $data[$k]) : null;
        $type = $data['project_type'];
        // Coloana veche `process` rămâne completată pentru rutare și pentru oferte: ștanțele și matrițele sunt același serviciu.
        $process = in_array($type, ['proiectare_stanta', 'fabricare_stanta', 'proiectare_fabricare_stanta', 'matrita'], true) ? 'proiectare_stante' : null;
        $technology = $process ? rescue(fn () => \App\Models\Technology::byProcess($process), null, false) : null;
        $operations = array_values(array_intersect(array_keys(QuoteRequest::OPERATIONS), (array) ($data['operations'] ?? [])));
        $failed = __('Cererea nu a putut fi salvată din cauza unei erori tehnice și NU a fost trimisă. Datele completate au fost păstrate – încercați din nou peste câteva minute sau sunați la :phone.', ['phone' => setting('company.phones', [])[0]['number'] ?? '']);
        try {
            $quote = $this->quotes->create([
                'kind' => 'oferta', 'idempotency_key' => $idem,
                'project_type' => $type, 'process' => $process, 'technology_id' => $technology?->id,
                'needs_consulting' => $consulting, 'needs_recommendation' => $consulting,
                'part_name' => $str('part_name'), 'description' => $str('description'),
                'material' => $str('material'), 'thickness' => $str('thickness'),
                'dimensions' => $str('dimensions'), 'tolerances' => $str('tolerances'),
                'quantity' => $str('quantity'), 'annual_volume' => $str('annual_volume'),
                'operations' => $operations ?: null, 'die_type' => $data['die_type'] ?? null, 'press_specs' => $str('press_specs'),
                'deadline' => $data['deadline'] ?? null, 'deadline_note' => $str('deadline_note'),
                'special_requirements' => $str('special_requirements'),
                'drawing_after_nda' => (bool) ($data['drawing_after_nda'] ?? false),
                'company' => $str('company'), 'vat' => $str('vat'), 'delivery_country' => $data['country'] ?? null, 'city' => $str('city'),
                'name' => $str('name'), 'position' => $str('position'), 'email' => $data['email'], 'phone' => $str('phone'),
                'website' => $str('company_website'), 'message' => $str('message'),
                'marketing_consent' => (bool) ($data['marketing'] ?? false), 'privacy_accepted_at' => now(),
                'source' => $data['source'] ?? 'rfq', 'ip_hash' => FormGuard::ipHash($request),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255), 'locale' => app()->getLocale(),
                'meta' => $this->meta($request),
            ], $files, $stash, $sid);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Două trimiteri simultane cu aceeași cheie: a doua găsește cererea creată de prima.
            if ($idem && ($existing = QuoteRequest::where('idempotency_key', $idem)->first())) {
                return $this->confirmed($request, $existing);
            }
            report($e);

            return $back()->with('quote_failed', $failed);
        } catch (\Throwable $e) {
            report($e);

            return $back()->with('quote_failed', $failed);
        }

        $this->recordScans($quote);
        $request->session()->forget(['quote_stash', 'quote_stash_key']);
        if ($quote->source === 'asistent_ai' && ($pid = $request->session()->get('ai.conversation'))) {
            \App\Models\AiConversation::where('public_id', $pid)->update(['led_to_quote' => true]);
        }
        $this->quotes->clearStash($sid);
        defer(fn () => app(Outbox::class)->sendFor('quote', $quote->id));

        return $this->confirmed($request, $quote, true);
    }

    /** Versiunea politicii acceptate + atribuirea primei vizite (utm_*, landing, referrer – doar gazda). */
    private function meta(Request $request): array
    {
        return ['policy_version' => (int) setting('cookies.policy_version', 1)] + CaptureAttribution::forSession($request);
    }

    /**
     * Rezultatul verificării fiecărui fișier stocat: conținut activ în PDF și scanarea antivirus, dacă este configurată.
     * Fără antivirus, starea este „not_scanned” – nu pretindem o scanare care nu a avut loc.
     */
    private function recordScans(QuoteRequest $quote): void
    {
        foreach ($quote->files()->get() as $file) {
            $scan = rescue(function () use ($file) {
                $abs = storage_path('app/private/'.$file->path);

                return is_file($abs) ? $this->inspector->scan($abs, pathinfo($file->path, PATHINFO_EXTENSION)) : ['status' => 'error', 'note' => 'fișierul lipsește'];
            }, ['status' => 'error', 'note' => 'verificarea nu a putut rula']);
            $file->forceFill(['scan_status' => $scan['status'], 'scan_note' => $scan['note']])->save();
            if (in_array($scan['status'], ['flagged', 'infected'], true)) {
                \App\Models\QuoteEvent::create(['quote_request_id' => $quote->id, 'type' => 'fisier',
                    'body' => 'Atenție la fișierul „'.$file->original_name.'”: '.($scan['note'] ?? $scan['status']).'.']);
            }
        }
    }

    /** $fresh = cererea tocmai a fost creată: confirmarea emite o singură dată evenimentul de analiză (flash, fără date personale). */
    private function confirmed(Request $request, QuoteRequest $quote, bool $fresh = false)
    {
        $to = redirect()->to(lroute('quote.sent', [], $quote->locale))->with('quote_ref', $quote->reference)->with('quote_kind', 'oferta');

        return $fresh ? $to->with('track_event', ['event' => 'rfq_submitted', 'project_type' => (string) $quote->project_type]) : $to;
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
                'description' => $d['message'], 'privacy_accepted_at' => now(), 'source' => 'contact',
                'ip_hash' => FormGuard::ipHash($request), 'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
                'locale' => app()->getLocale(), 'meta' => $this->meta($request),
            ], [], [], $request->session()->getId());
        } catch (\Throwable $e) {
            report($e);

            return $back()->withErrors(['message' => __('Mesajul nu a putut fi salvat și NU a fost trimis. Încercați din nou sau sunați-ne.')], 'mesaj');
        }
        defer(fn () => app(Outbox::class)->sendFor('quote', $quote->id));

        return redirect()->to(lroute('quote.sent'))->with('quote_ref', $quote->reference)->with('quote_kind', 'contact')
            ->with('track_event', ['event' => 'contact_submitted']);
    }

    public function sent(Request $request)
    {
        $ref = $request->session()->get('quote_ref');

        return response()->view('pages.quote-sent', [
            'ref' => $ref,
            'kind' => $request->session()->get('quote_kind', 'oferta'),
            'mailQueued' => true,
            'track' => $this->trackEvent($request->session()->get('track_event')),
            'metaTitle' => __('Cerere înregistrată').' | '.setting('seo.site_name', 'FEPO'),
            'noindex' => true,
        ]);
    }

    /** Doar evenimentele și parametrii cunoscuți ajung în pagină: fără date personale, nume de fișiere sau text liber. */
    private function trackEvent(mixed $flash): ?array
    {
        if (! is_array($flash) || ! in_array($flash['event'] ?? null, ['rfq_submitted', 'contact_submitted'], true)) {
            return null;
        }
        $out = ['event' => $flash['event']];
        if ($flash['event'] === 'rfq_submitted' && array_key_exists($flash['project_type'] ?? '', QuoteRequest::PROJECT_TYPES)) {
            $out['project_type'] = $flash['project_type'];
        }

        return $out;
    }
}

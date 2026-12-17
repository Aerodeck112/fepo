{{--
    Configuratorul RFQ în 5 pași. Fără JavaScript este un singur formular lung, cu cinci <fieldset>-uri;
    resources/js/wizard.js îl transformă într-un asistent pas cu pas. Validarea de pe server este cea care decide.
    Nu se afișează și nu se calculează niciun preț.
--}}
@php
    use App\Http\Controllers\QuoteController;
    use App\Models\QuoteRequest;

    $bag = $errors->getBag('oferta');
    $stash = session('quote_stash', []);
    $maxFiles = (int) config('fepo.uploads.quote_max_files');
    $maxKb = (int) config('fepo.uploads.quote_max_kb');
    $totalKb = (int) config('fepo.uploads.quote_total_max_kb', $maxKb * 3);
    $maxMb = (int) round($maxKb / 1024);
    $totalMb = (int) round($totalKb / 1024);
    $exts = config('fepo.uploads.quote_extensions');
    $extList = implode(', ', array_map('strtoupper', $exts));

    // Pasul deschis după o eroare de pe server: primul pas care are o eroare.
    $stepOf = [];
    foreach (QuoteController::STEP_FIELDS as $n => $fields) { foreach ($fields as $f) { $stepOf[$f] = $n; } }
    $startStep = 1;
    if ($bag->any()) {
        $startStep = 5;
        foreach (array_keys($bag->messages()) as $k) { $startStep = min($startStep, $stepOf[explode('.', $k)[0]] ?? 5); }
    }
    $fieldId = fn (string $k) => 'rfq-'.str_replace('_', '-', explode('.', $k)[0]);

    $preType = array_key_exists((string) request('tip'), QuoteRequest::PROJECT_TYPES) ? (string) request('tip') : null;
    $selType = old('project_type', $preType);
    $typeHelp = [
        'proiectare_stanta' => __('Aveți piesa sau desenul ei și aveți nevoie de proiectul ștanței.'),
        'fabricare_stanta' => __('Aveți proiectul ștanței și căutați execuția.'),
        'proiectare_fabricare_stanta' => __('Proiectul și execuția ștanței, pornind de la piesa dumneavoastră.'),
        'matrita' => __('Matriță de formare: proiectare, fabricare sau ambele.'),
        'analiza_tehnica' => __('Verificarea unei soluții sau a fezabilității unei piese, înainte de a decide.'),
        'alt_proiect' => __('Un proiect special, care nu se încadrează mai sus. Îl descrieți în pasul următor.'),
    ];
    $oldOps = array_filter((array) old('operations', []), 'is_string');
    $consulting = (bool) old('needs_consulting');
    $countries = collect(config('fepo.delivery_countries'))->mapWithKeys(fn ($c) => [$c => country_name($c)])->sort(fn ($a, $b) => strcoll($a, $b))->all();
    $country = old('country', 'RO');
    $idem = old('_idem') ?: (string) \Illuminate\Support\Str::uuid();
    $steps = [1 => __('Tipul proiectului'), 2 => __('Specificații tehnice'), 3 => __('Documentație'), 4 => __('Datele companiei'), 5 => __('Confirmare')];
    $legend = fn (int $n) => __('Pasul :n din :total', ['n' => $n, 'total' => 5]);
    $size = fn (int $b) => $b >= 1048576 ? number_format($b / 1048576, 1, ',', '.').' MB' : max(1, (int) round($b / 1024)).' KB';

    // Textele folosite de JavaScript, traduse aici (fișierul JS nu conține texte pentru vizitator).
    $js = [
        'progress' => __('Pasul :n din :total', ['total' => 5]),
        'required' => __('Completați acest câmp.'),
        'project_type' => __('Alegeți tipul proiectului.'),
        'material' => __('Indicați materialul sau bifați „Nu cunosc toate detaliile”.'),
        'part' => __('Indicați denumirea piesei sau o scurtă descriere – ori bifați „Nu cunosc toate detaliile”.'),
        'company' => __('Completați denumirea companiei.'),
        'name' => __('Completați persoana de contact.'),
        'email_required' => __('Completați adresa de email.'),
        'email' => __('Adresa de email nu pare validă.'),
        'phone' => __('Numărul de telefon poate conține doar cifre, spații și + ( ) - . /'),
        'vat' => __('CUI / codul de TVA poate conține doar litere, cifre, spații și . - /'),
        'website' => __('Adresa site-ului nu pare validă (exemplu: www.companie.ro).'),
        'deadline' => __('Termenul estimat nu poate fi în trecut.'),
        'privacy' => __('Pentru a trimite cererea, confirmați că ați citit Politica de confidențialitate.'),
        'step_errors' => __('Verificați câmpurile marcate înainte de a continua.'),
        'file_type' => __('„:name”: tipul fișierului nu este acceptat.'),
        'file_size' => __('„:name” depășește :mb MB.', ['mb' => $maxMb]),
        'file_count' => __('Puteți atașa cel mult :n fișiere în total.', ['n' => $maxFiles]),
        'file_total' => __('Fișierele depășesc împreună :mb MB.', ['mb' => $totalMb]),
        'file_empty' => __('„:name” este un fișier gol.'),
        'file_added' => __('Fișier adăugat: :name'),
        'file_removed' => __('Fișier eliminat: :name'),
        'remove' => __('Elimină'),
        'remove_name' => __('Elimină fișierul :name'),
        'edit' => __('Modifică'),
        'edit_step' => __('Modifică: :step'),
        'none' => __('Necompletat'),
        'yes' => __('Da'),
        'files' => __('Fișiere atașate'),
        'files_kept' => __('Fișiere păstrate de la trimiterea anterioară'),
        'no_files' => __('Niciun fișier atașat'),
        'sending' => __('Se trimite…'),
        'prefilled' => __('Am precompletat câmpurile cu informațiile din conversația cu asistentul. Verificați-le înainte de trimitere.'),
        'privacy_label' => __('Politica de confidențialitate'),
        'marketing_label' => __('Informări comerciale'),
        'accepted' => __('Acceptată'),
        'steps' => $steps,
    ];
@endphp
@push('head')
    @vite('resources/css/rfq.css')
@endpush
<section class="rfq" id="formular" aria-labelledby="rfq-title">
    <div class="rfq__wrap">
        <form class="rfq__sheet" method="post" action="{{ route('quote.store') }}" enctype="multipart/form-data" novalidate
              data-wizard data-start-step="{{ $startStep }}" data-server-errors="{{ $bag->any() || session('quote_failed') || old('_idem') ? '1' : '0' }}"
              data-max-files="{{ max(0, $maxFiles - count($stash)) }}" data-max-bytes="{{ $maxKb * 1024 }}"
              data-total-bytes="{{ max(0, $totalKb * 1024 - array_sum(array_column($stash, 'size'))) }}" data-exts="{{ implode(',', $exts) }}">
            @csrf
            <input type="hidden" name="_t" value="{{ \App\Support\FormGuard::token() }}">
            <input type="hidden" name="_locale" value="{{ app()->getLocale() }}">
            <input type="hidden" name="_idem" value="{{ $idem }}">
            <input type="hidden" name="source" value="{{ old('source') === 'asistent_ai' ? 'asistent_ai' : 'rfq' }}" data-source>
            {{-- capcană anti-spam: câmp invizibil, pe care oamenii nu îl completează --}}
            <div class="rfq-hp" aria-hidden="true"><label>{{ __('Nu completați acest câmp') }} <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <script type="application/json" data-rfq-i18n>{!! json_encode($js, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>

            <header class="rfq__head">
                <div class="rfq__title">
                    <p class="rfq-kicker">{{ __('Cerere de ofertă') }} · RFQ</p>
                    <h2 id="rfq-title">{{ __('Configurați cererea în cinci pași') }}</h2>
                    <p class="rfq__lead">{{ __('Completați ce știți. Câmpurile marcate cu * sunt obligatorii; restul ne ajută să înțelegem proiectul.') }}</p>
                </div>
                <ol class="rfq-steps" data-rfq-steps aria-label="{{ __('Pașii cererii') }}">
                    @foreach ($steps as $n => $label)
                        <li class="rfq-steps__i @if ($n === $startStep) is-current @endif" data-step-tab="{{ $n }}"><span class="rfq-steps__n" aria-hidden="true">{{ sprintf('%02d', $n) }}</span><span class="rfq-steps__l">{{ $label }}</span></li>
                    @endforeach
                </ol>
                <p class="rfq-progress" data-rfq-progress aria-live="polite" hidden></p>
            </header>

            @if ($bag->any())
                <div class="rfq-alert" role="alert" tabindex="-1" data-focus>
                    <p><strong>{{ __('Cererea nu a fost trimisă.') }}</strong> {{ __('Corectați câmpurile de mai jos. Datele completate au fost păstrate.') }}</p>
                    <ul>
                        @foreach ($bag->messages() as $k => $msgs)
                            <li><a href="#{{ str_starts_with($k, 'files') ? 'rfq-files' : $fieldId($k) }}" data-rfq-goto="{{ $stepOf[explode('.', $k)[0]] ?? 5 }}">{{ $msgs[0] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('quote_failed'))
                <div class="rfq-alert" role="alert" tabindex="-1" data-focus><p>{{ session('quote_failed') }}</p></div>
            @endif

            {{-- 1 ─ Tipul proiectului --}}
            <fieldset class="rfq-step @if ($startStep === 1) is-active @endif" data-step="1">
                <legend class="rfq-step__legend"><span class="rfq-step__no">{{ $legend(1) }}</span> <h3 class="rfq-step__h" data-step-heading tabindex="-1">{{ $steps[1] }}</h3></legend>
                <p class="rfq-step__intro" id="rfq-project-type-hint">{{ __('Ce fel de proiect aveți? Alegeți varianta cea mai apropiată.') }} <span class="rfq-req" aria-hidden="true">*</span></p>
                <div class="rfq-cards @if ($bag->has('project_type')) has-error @endif" role="radiogroup" aria-labelledby="rfq-project-type-hint" aria-describedby="rfq-project-type-err" aria-required="true" data-field="project_type" id="rfq-project-type">
                    @foreach (QuoteRequest::PROJECT_TYPES as $k => $label)
                        <label class="rfq-card">
                            <input type="radio" name="project_type" value="{{ $k }}" required @checked($selType === $k)>
                            <span class="rfq-card__box">
                                <span class="rfq-card__no" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <span class="rfq-card__t">{{ __($label) }}</span>
                                <span class="rfq-card__d">{{ $typeHelp[$k] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <p class="rfq-err" id="rfq-project-type-err" data-err @if (! $bag->has('project_type')) hidden @endif>{{ $bag->first('project_type') }}</p>
            </fieldset>

            {{-- 2 ─ Specificații tehnice --}}
            <fieldset class="rfq-step @if ($startStep === 2) is-active @endif" data-step="2">
                <legend class="rfq-step__legend"><span class="rfq-step__no">{{ $legend(2) }}</span> <h3 class="rfq-step__h" data-step-heading tabindex="-1">{{ $steps[2] }}</h3></legend>
                <label class="rfq-consult">
                    <input type="checkbox" name="needs_consulting" value="1" @checked($consulting) data-consulting>
                    <span class="rfq-consult__box">
                        <span class="rfq-consult__t">{{ __('Nu cunosc toate detaliile / am nevoie de consultanță tehnică') }}</span>
                        <span class="rfq-consult__d">{{ __('Bifați și completați doar ce știți: toate câmpurile din acest pas devin opționale, iar detaliile le stabilim împreună.') }}</span>
                    </span>
                </label>
                <p class="rfq-hint rfq-hint--rule">{{ __('Fără această bifă avem nevoie cel puțin de material și de denumirea sau descrierea piesei.') }}</p>

                <h4 class="rfq-sub">{{ __('Piesa') }}</h4>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'part_name', 'label' => __('Denumirea piesei'), 'max' => 190, 'hint' => __('Denumirea sau codul sub care o cunoașteți.'), 'attrs' => 'data-tech-req="part"'])
                    @include('pages.partials.rfq.field', ['name' => 'material', 'label' => __('Material'), 'max' => 80, 'hint' => __('Marca sau tipul materialului, așa cum apare pe desen.'), 'attrs' => 'data-tech-req="material"'])
                    @include('pages.partials.rfq.field', ['name' => 'thickness', 'label' => __('Grosimea materialului'), 'max' => 60, 'hint' => __('Cu unitatea de măsură, de exemplu în mm.')])
                    @include('pages.partials.rfq.field', ['name' => 'dimensions', 'label' => __('Dimensiuni aproximative'), 'max' => 120, 'hint' => __('Gabaritul piesei: lungime × lățime × înălțime.')])
                    @include('pages.partials.rfq.field', ['name' => 'description', 'label' => __('Descrierea piesei sau a proiectului'), 'rows' => 4, 'max' => 6000, 'wide' => true, 'hint' => __('La ce folosește piesa, ce aveți deja (desen, model 3D, mostră) și ce așteptați de la noi.'), 'attrs' => 'data-tech-req="part"'])
                    @include('pages.partials.rfq.field', ['name' => 'tolerances', 'label' => __('Toleranțe solicitate'), 'max' => 500, 'wide' => true, 'hint' => __('Cotele critice și toleranțele lor sau clasa generală de toleranțe.')])
                </div>

                <h4 class="rfq-sub">{{ __('Producția') }}</h4>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'quantity', 'label' => __('Cantitate estimată'), 'max' => 60, 'hint' => __('Numărul de piese pentru prima comandă sau pe lot.')])
                    @include('pages.partials.rfq.field', ['name' => 'annual_volume', 'label' => __('Volum anual de producție'), 'max' => 60, 'hint' => __('Estimarea dumneavoastră, în bucăți pe an.')])
                </div>

                <h4 class="rfq-sub">{{ __('Operațiunea și ștanța') }}</h4>
                <fieldset class="rfq-group @if ($bag->has('operations') || $bag->has('operations.*')) has-error @endif" data-field="operations" id="rfq-operations">
                    <legend class="rfq-label">{{ __('Tipul operațiunii') }} <span class="rfq-opt">{{ __('puteți alege mai multe') }}</span></legend>
                    <div class="rfq-chips">
                        @foreach (QuoteRequest::OPERATIONS as $k => $label)
                            <label class="rfq-chip"><input type="checkbox" name="operations[]" value="{{ $k }}" @checked(in_array($k, $oldOps, true))><span>{{ __($label) }}</span></label>
                        @endforeach
                    </div>
                    <p class="rfq-err" data-err @if (! $bag->has('operations.*')) hidden @endif>{{ \Illuminate\Support\Arr::first(\Illuminate\Support\Arr::flatten($bag->get('operations.*'))) }}</p>
                </fieldset>
                <fieldset class="rfq-group @if ($bag->has('die_type')) has-error @endif" data-field="die_type" id="rfq-die-type">
                    <legend class="rfq-label">{{ __('Tipul ștanței, dacă este cunoscut') }}</legend>
                    <div class="rfq-chips">
                        @foreach (QuoteRequest::DIE_TYPES as $k => $label)
                            <label class="rfq-chip"><input type="radio" name="die_type" value="{{ $k }}" @checked(old('die_type') === $k)><span>{{ __($label) }}</span></label>
                        @endforeach
                    </div>
                    <p class="rfq-err" data-err @if (! $bag->has('die_type')) hidden @endif>{{ $bag->first('die_type') }}</p>
                </fieldset>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'press_specs', 'label' => __('Specificațiile presei, dacă sunt cunoscute'), 'rows' => 3, 'max' => 2000, 'wide' => true, 'hint' => __('Presa pe care va lucra ștanța: forță, dimensiunile mesei, cursă, înălțime de închidere.')])
                </div>

                <h4 class="rfq-sub">{{ __('Termen și cerințe') }}</h4>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'deadline', 'label' => __('Termen estimat'), 'type' => 'date', 'max' => 10, 'hint' => __('Data până la care aveți nevoie de rezultat, dacă o știți.'), 'attrs' => 'min="'.now()->toDateString().'"'])
                    @include('pages.partials.rfq.field', ['name' => 'deadline_note', 'label' => __('Detalii despre termen'), 'max' => 120, 'hint' => __('De exemplu etape intermediare sau o perioadă aproximativă.')])
                    @include('pages.partials.rfq.field', ['name' => 'special_requirements', 'label' => __('Cerințe speciale'), 'rows' => 3, 'max' => 4000, 'wide' => true, 'hint' => __('Standarde, tratamente, documentație, condiții de recepție sau orice altă cerință.')])
                </div>
            </fieldset>

            {{-- 3 ─ Documentație --}}
            <fieldset class="rfq-step @if ($startStep === 3) is-active @endif" data-step="3">
                <legend class="rfq-step__legend"><span class="rfq-step__no">{{ $legend(3) }}</span> <h3 class="rfq-step__h" data-step-heading tabindex="-1">{{ $steps[3] }}</h3></legend>
                <p class="rfq-step__intro">{{ __('Desenele și modelele sunt stocate privat și sunt văzute doar de persoanele din FEPO care analizează cererea.') }}</p>
                @if ($stash)
                    <div class="rfq-stash" data-rfq-stash>
                        <p class="rfq-label">{{ __('Fișiere păstrate de la trimiterea anterioară') }}</p>
                        <ul class="rfq-files">
                            @foreach ($stash as $f)
                                <li class="rfq-file"><span class="rfq-file__n" data-stash-name>{{ $f['name'] }}</span><span class="rfq-file__s">{{ $size((int) $f['size']) }}</span>
                                    <label class="rfq-file__rm"><input type="checkbox" name="stash_remove[]" value="{{ $f['token'] }}"> <span>{{ __('Elimină') }}</span></label></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="rfq-field rfq-field--wide @if ($bag->has('files') || $bag->has('files.*')) has-error @endif" data-field="files">
                    <label class="rfq-label" for="rfq-files">{{ __('Fișiere') }} <span class="rfq-opt">{{ __('opțional') }}</span></label>
                    <p class="rfq-hint" id="rfq-files-hint">{{ __('Cel mult :count fișiere, maximum :mb MB fiecare și :total MB în total. Formate acceptate: :types.', ['count' => $maxFiles, 'mb' => $maxMb, 'total' => $totalMb, 'types' => $extList]) }}</p>
                    <div class="rfq-drop" data-drop>
                        <span class="rfq-drop__icon" aria-hidden="true"></span>
                        <span class="rfq-drop__t" data-drop-text hidden>{{ __('Trageți fișierele aici sau') }}</span>
                        <input class="rfq-drop__input" id="rfq-files" name="files[]" type="file" multiple accept="{{ implode(',', array_map(fn ($x) => '.'.$x, $exts)) }}" aria-describedby="rfq-files-hint rfq-files-err" data-files>
                    </div>
                    <ul class="rfq-files" data-file-list></ul>
                    <p class="rfq-sr" data-file-status aria-live="polite"></p>
                    <div class="rfq-err" id="rfq-files-err" data-err @if (! $bag->has('files') && ! $bag->has('files.*')) hidden @endif>
                        @foreach (array_merge($bag->get('files'), \Illuminate\Support\Arr::flatten($bag->get('files.*'))) as $m)<span>{{ $m }}</span>@endforeach
                    </div>
                </div>
                <label class="rfq-check">
                    <input type="checkbox" name="drawing_after_nda" value="1" @checked(old('drawing_after_nda'))>
                    <span>{{ __('Trimit desenele după semnarea unui acord de confidențialitate (NDA)') }}</span>
                </label>
            </fieldset>

            {{-- 4 ─ Datele companiei --}}
            <fieldset class="rfq-step @if ($startStep === 4) is-active @endif" data-step="4">
                <legend class="rfq-step__legend"><span class="rfq-step__no">{{ $legend(4) }}</span> <h3 class="rfq-step__h" data-step-heading tabindex="-1">{{ $steps[4] }}</h3></legend>
                <h4 class="rfq-sub">{{ __('Compania') }}</h4>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'company', 'label' => __('Denumirea companiei'), 'required' => true, 'max' => 160, 'autocomplete' => 'organization'])
                    @include('pages.partials.rfq.field', ['name' => 'vat', 'label' => __('CUI / cod de TVA'), 'max' => 40, 'optional' => true])
                    <div class="rfq-field @if ($bag->has('country')) has-error @endif" data-field="country">
                        <label class="rfq-label" for="rfq-country">{{ __('Țara') }}</label>
                        <select class="rfq-input rfq-input--select" id="rfq-country" name="country" autocomplete="country" aria-describedby="rfq-country-err" @if ($bag->has('country')) aria-invalid="true" @endif>
                            <option value="">{{ __('Altă țară / nu doresc să precizez') }}</option>
                            @foreach ($countries as $code => $n)<option value="{{ $code }}" @selected($country === $code)>{{ $n }}</option>@endforeach
                        </select>
                        <p class="rfq-err" id="rfq-country-err" data-err @if (! $bag->has('country')) hidden @endif>{{ $bag->first('country') }}</p>
                    </div>
                    @include('pages.partials.rfq.field', ['name' => 'city', 'label' => __('Localitatea'), 'max' => 120, 'optional' => true, 'autocomplete' => 'address-level2'])
                    @include('pages.partials.rfq.field', ['name' => 'company_website', 'label' => __('Website'), 'max' => 190, 'optional' => true, 'wide' => true, 'autocomplete' => 'url', 'inputmode' => 'url'])
                </div>
                <h4 class="rfq-sub">{{ __('Persoana de contact') }}</h4>
                <div class="rfq-grid">
                    @include('pages.partials.rfq.field', ['name' => 'name', 'label' => __('Persoana de contact'), 'required' => true, 'max' => 120, 'autocomplete' => 'name'])
                    @include('pages.partials.rfq.field', ['name' => 'position', 'label' => __('Funcția'), 'max' => 120, 'optional' => true, 'autocomplete' => 'organization-title'])
                    @include('pages.partials.rfq.field', ['name' => 'email', 'label' => __('Email'), 'type' => 'email', 'required' => true, 'max' => 190, 'autocomplete' => 'email'])
                    @include('pages.partials.rfq.field', ['name' => 'phone', 'label' => __('Telefon'), 'type' => 'tel', 'max' => 40, 'optional' => true, 'autocomplete' => 'tel'])
                    @include('pages.partials.rfq.field', ['name' => 'message', 'label' => __('Mesaj suplimentar'), 'rows' => 4, 'max' => 4000, 'optional' => true, 'wide' => true])
                </div>
                <div class="rfq-consents">
                    <div class="@if ($bag->has('privacy')) has-error @endif" data-field="privacy">
                        <label class="rfq-check">
                            <input type="checkbox" id="rfq-privacy" name="privacy" value="1" required aria-required="true" aria-describedby="rfq-privacy-err" @checked(old('privacy')) @if ($bag->has('privacy')) aria-invalid="true" @endif>
                            <span>{{ __('Am citit') }} <a href="{{ page_url('politica-de-confidentialitate') }}" target="_blank" rel="noopener">{{ __('Politica de confidențialitate') }}</a> {{ __('și sunt de acord cu prelucrarea datelor pentru analiza cererii și pregătirea ofertei.') }} <span class="rfq-req" aria-hidden="true">*</span></span>
                        </label>
                        <p class="rfq-err" id="rfq-privacy-err" data-err @if (! $bag->has('privacy')) hidden @endif>{{ $bag->first('privacy') }}</p>
                    </div>
                    <label class="rfq-check">
                        <input type="checkbox" id="rfq-marketing" name="marketing" value="1" @checked(old('marketing'))>
                        <span>{{ __('Opțional: doresc să primesc ocazional informări comerciale de la FEPO. Mă pot dezabona oricând.') }}</span>
                    </label>
                </div>
            </fieldset>

            {{-- 5 ─ Confirmare --}}
            <fieldset class="rfq-step @if ($startStep === 5) is-active @endif" data-step="5">
                <legend class="rfq-step__legend"><span class="rfq-step__no">{{ $legend(5) }}</span> <h3 class="rfq-step__h" data-step-heading tabindex="-1">{{ $steps[5] }}</h3></legend>
                <p class="rfq-step__intro" data-rfq-summary-intro hidden>{{ __('Verificați datele înainte de trimitere. Puteți reveni la orice pas pentru modificări.') }}</p>
                <noscript><p class="rfq-step__intro">{{ __('Verificați datele completate mai sus, apoi trimiteți cererea.') }}</p></noscript>
                <div class="rfq-summary" data-rfq-summary hidden></div>
                <p class="rfq-note">{{ __('Trimiterea cererii nu vă obligă la nimic. Nu afișăm prețuri pe site: oferta se întocmește după analiza tehnică a cererii.') }}</p>
                <div class="rfq-submit"><button class="rfq-btn rfq-btn--primary" type="submit" data-submit>{{ __('Trimite cererea') }}</button></div>
            </fieldset>

            <div class="rfq-nav" data-wizard-nav hidden>
                <button class="rfq-btn rfq-btn--ghost" type="button" data-prev>{{ __('Înapoi') }}</button>
                <p class="rfq-nav__msg" data-nav-msg role="status"></p>
                <button class="rfq-btn rfq-btn--primary" type="button" data-next>{{ __('Continuă') }}</button>
            </div>
        </form>

        <aside class="rfq__aside" aria-labelledby="rfq-next-title">
            <h2 id="rfq-next-title">{{ __('Ce urmează') }}</h2>
            <ol class="rfq-next">
                <li><strong>{{ __('Primiți un număr RFQ') }}</strong><span>{{ __('Pe ecran și pe email, imediat după trimitere.') }}</span></li>
                <li><strong>{{ __('Cererea ajunge la departamentul comercial') }}</strong><span>{{ __('Datele tehnice și documentația sunt analizate de un inginer.') }}</span></li>
                <li><strong>{{ __('Vă contactăm') }}</strong><span>{{ __('Pentru clarificări, dacă lipsesc date, apoi cu oferta întocmită pe baza analizei.') }}</span></li>
            </ol>
            <p class="rfq__conf">{{ __('Documentația rămâne confidențială. Dacă preferați, bifați opțiunea NDA și trimiteți desenele după semnarea acordului de confidențialitate.') }}</p>
            @if (setting('company.phones'))
                <h3>{{ __('Preferați telefonul?') }}</h3>
                <ul class="rfq__phones">
                    @foreach (setting('company.phones', []) as $p)
                        <li><span>{{ __($p['label']) }}</span> <a href="{{ tel_href($p['number']) }}">{{ $p['number'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
</section>

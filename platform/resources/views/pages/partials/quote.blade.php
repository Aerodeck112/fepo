@php
    use App\Models\QuoteRequest;
    $bag = $errors->getBag('oferta');
    $stash = session('quote_stash', []);
    $maxFiles = config('fepo.uploads.quote_max_files');
    $maxMb = (int) round(config('fepo.uploads.quote_max_kb') / 1024);
    $exts = config('fepo.uploads.quote_extensions');
    $stepOf = ['entry' => 1, 'process' => 1, 'finish' => 1, 'part_type' => 1, 'description' => 1, 'application' => 1,
        'material' => 2, 'thickness' => 2, 'dimensions' => 2, 'tolerances' => 2, 'annual_volume' => 2, 'lot_size' => 2, 'quantity' => 2, 'deadline' => 2, 'deadline_note' => 2,
        'files' => 3, 'files.*' => 3, 'drawing_after_nda' => 3,
        'name' => 4, 'company' => 4, 'email' => 4, 'phone' => 4, 'city' => 4, 'delivery_country' => 4, 'privacy' => 5];
    $errStep = 1;
    foreach (array_keys($bag->messages()) as $k) { $errStep = $stepOf[preg_replace('/\.\d+$/', '.*', $k)] ?? 5; break; }
    $startStep = $bag->any() ? $errStep : 1;
    // Preselecție din paginile tehnologice: ?proces=stantare_progresiva&intrare=desen
    $preProcess = array_key_exists((string) request('proces'), QuoteRequest::PROCESSES) ? request('proces') : 'nu_stiu';
    $preEntry = array_key_exists((string) request('intrare'), QuoteRequest::ENTRIES) ? request('intrare') : null;
    $entry = old('entry', $preEntry);
    $countries = collect(config('fepo.delivery_countries'))->mapWithKeys(fn ($c) => [$c => country_name($c)])->sort(fn ($a, $b) => strcoll($a, $b))->all();
    $idem = old('_idem') ?: (string) \Illuminate\Support\Str::uuid();
    $e = fn ($f) => $bag->has($f) ? 'aria-invalid=true aria-describedby='.str_replace('.', '-', $f).'-e' : '';
    $err = fn ($f) => $bag->has($f) ? '<p class="err" id="'.e(str_replace('.', '-', $f)).'-e">'.e($bag->first($f)).'</p>' : '';
@endphp
<section class="sec sec--zinc" id="formular">
    <div class="wrap wizard">
        <form class="wizard__panel" method="post" action="{{ route('quote.store') }}" enctype="multipart/form-data" novalidate
              data-wizard data-start-step="{{ $startStep }}" data-max-files="{{ $maxFiles }}" data-max-bytes="{{ config('fepo.uploads.quote_max_kb') * 1024 }}" data-exts="{{ implode(',', $exts) }}">
            @csrf
            <input type="hidden" name="_t" value="{{ \App\Support\FormGuard::token() }}">
            <input type="hidden" name="_locale" value="{{ app()->getLocale() }}">
            <input type="hidden" name="_idem" value="{{ $idem }}">
            <input type="hidden" name="source" value="{{ old('source', 'formular') }}" data-source>
            <div class="hp" aria-hidden="true"><label>{{ __('Website') }} <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

            <ol class="wizard__steps" data-wizard-progress aria-label="{{ __('Pașii formularului') }}">
                <li>{{ __('Reperul') }}</li><li>{{ __('Date tehnice') }}</li><li>{{ __('Fișiere') }}</li><li>{{ __('Contact') }}</li><li>{{ __('Trimitere') }}</li>
            </ol>

            @if ($bag->any())
                <div class="alert" role="alert" tabindex="-1" data-focus>
                    <strong>{{ __('Cererea nu a fost trimisă.') }}</strong> {{ __('Verificați câmpurile marcate. Datele completate au fost păstrate.') }}
                    <ul>@foreach ($bag->all() as $m)<li>{{ $m }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('quote_failed'))
                <div class="alert" role="alert" tabindex="-1" data-focus>{{ session('quote_failed') }}</div>
            @endif

            <fieldset class="wizard__step @if ($startStep === 1) is-active @endif" data-step="1">
                <legend class="sr-only">{{ __('Pasul 1 din 5: reperul') }}</legend>
                <h2>{{ __('Cu ce începem') }}</h2>
                <div class="entries" role="radiogroup" aria-label="{{ __('Punctul de plecare') }}" {!! $e('entry') !!}>
                    <label class="entry"><input type="radio" name="entry" value="desen" required @checked($entry === 'desen')>
                        <span class="entry__t">{{ __('Am un desen') }}</span>
                        <span class="entry__d">{{ __('Desen cotat (PDF), model 3D (STEP) sau contur (DXF).') }}</span></label>
                    <label class="entry"><input type="radio" name="entry" value="proiectare" required @checked($entry === 'proiectare')>
                        <span class="entry__t">{{ __('Am nevoie de proiectare') }}</span>
                        <span class="entry__d">{{ __('O idee, o piesă veche sau o funcție de îndeplinit.') }}</span></label>
                </div>
                {!! $err('entry') !!}
                <div class="grid-2">
                    <div class="field"><label for="q-process">{{ __('Procesul dorit') }}</label>
                        <select class="select" id="q-process" name="process">
                            @foreach (QuoteRequest::PROCESSES as $k => $label)<option value="{{ $k }}" @selected(old('process', $preProcess) === $k)>{{ __($label) }}</option>@endforeach
                        </select>
                    </div>
                    <div class="field"><label for="q-finish">{{ __('Finisaj') }} <span class="opt">{{ __('(opțional)') }}</span></label>
                        <select class="select" id="q-finish" name="finish">
                            <option value="">{{ __('Alegeți') }}</option>
                            @foreach (QuoteRequest::FINISHES as $k => $label)<option value="{{ $k }}" @selected(old('finish') === $k)>{{ __($label) }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="field"><label for="q-type">{{ __('Tipul reperului') }} <span class="opt">{{ __('(opțional)') }}</span></label>
                    <select class="select" id="q-type" name="part_type">
                        <option value="">{{ __('Alegeți') }}</option>
                        @foreach (QuoteRequest::PART_TYPES as $k => $label)<option value="{{ $k }}" @selected(old('part_type') === $k)>{{ __($label) }}</option>@endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="q-desc">{{ __('Descrierea reperului și a cerințelor') }}</label>
                    <p class="hint" id="q-desc-h">{{ __('Ce este piesa, unde se montează, ce trebuie să reziste, ce standarde se aplică.') }}</p>
                    <textarea class="textarea" id="q-desc" name="description" required minlength="10" maxlength="6000" aria-describedby="q-desc-h" {!! $e('description') !!}>{{ old('description') }}</textarea>{!! $err('description') !!}
                </div>
                <div class="field"><label for="q-app">{{ __('Aplicația') }} <span class="opt">{{ __('(opțional)') }}</span></label><input class="input" id="q-app" name="application" maxlength="190" placeholder="{{ __('ex. suport pentru panouri, industria auto') }}" value="{{ old('application') }}"></div>
            </fieldset>

            <fieldset class="wizard__step @if ($startStep === 2) is-active @endif" data-step="2">
                <legend class="sr-only">{{ __('Pasul 2 din 5: date tehnice') }}</legend>
                <h2>{{ __('Date tehnice') }}</h2>
                <p class="muted small">{{ __('Toate câmpurile sunt opționale. Completați ce știți: inginerul vă întreabă ce lipsește.') }}</p>
                <div class="grid-2">
                    <div class="field"><label for="q-material">{{ __('Material') }}</label><input class="input" id="q-material" name="material" maxlength="80" placeholder="{{ __('ex. DC01, S355, inox 1.4301') }}" value="{{ old('material') }}"></div>
                    <div class="field"><label for="q-thick">{{ __('Grosime') }}</label><input class="input" id="q-thick" name="thickness" maxlength="60" placeholder="{{ __('ex. 2 mm') }}" value="{{ old('thickness') }}"></div>
                    <div class="field"><label for="q-dims">{{ __('Dimensiuni de gabarit') }}</label><input class="input" id="q-dims" name="dimensions" maxlength="120" placeholder="{{ __('ex. 120 × 60 × 25 mm') }}" value="{{ old('dimensions') }}"></div>
                    <div class="field"><label for="q-tol">{{ __('Toleranțe critice') }}</label><input class="input" id="q-tol" name="tolerances" maxlength="500" placeholder="{{ __('ex. găuri ±0,1 mm') }}" value="{{ old('tolerances') }}"></div>
                    <div class="field"><label for="q-annual">{{ __('Volum anual') }}</label><input class="input" id="q-annual" name="annual_volume" maxlength="60" placeholder="{{ __('ex. 50.000 buc./an') }}" value="{{ old('annual_volume') }}"></div>
                    <div class="field"><label for="q-lot">{{ __('Mărimea lotului') }}</label><input class="input" id="q-lot" name="lot_size" maxlength="60" placeholder="{{ __('ex. 5.000 buc.') }}" value="{{ old('lot_size') }}"></div>
                    <div class="field"><label for="q-deadline">{{ __('Termen dorit') }}</label><input class="input" id="q-deadline" name="deadline" type="date" min="{{ now()->toDateString() }}" value="{{ old('deadline') }}" {!! $e('deadline') !!}>{!! $err('deadline') !!}</div>
                    <div class="field"><label for="q-dnote">{{ __('Detalii termen') }}</label><input class="input" id="q-dnote" name="deadline_note" maxlength="120" placeholder="{{ __('ex. prima livrare în martie') }}" value="{{ old('deadline_note') }}"></div>
                </div>
            </fieldset>

            <fieldset class="wizard__step @if ($startStep === 3) is-active @endif" data-step="3">
                <legend class="sr-only">{{ __('Pasul 3 din 5: fișiere') }}</legend>
                <h2>{{ __('Desene și modele') }}</h2>
                <p class="muted small">{{ __('Până la :count fișiere de maximum :mb MB fiecare: :types.', ['count' => $maxFiles, 'mb' => $maxMb, 'types' => implode(', ', array_map('strtoupper', $exts))]) }} {{ __('Fișierele sunt private: le văd doar inginerii companiilor care analizează cererea.') }}</p>
                @if ($stash)
                    <div class="alert alert--ok" role="status">{{ __('Fișierele încărcate anterior au fost păstrate:') }}
                        <ul>@foreach ($stash as $f)<li>{{ $f['name'] }} ({{ number_format($f['size'] / 1048576, 1, ',', '') }} MB)</li>@endforeach</ul>
                    </div>
                @endif
                <div class="field">
                    <label class="drop" for="q-files" data-drop>
                        <strong>{{ __('Alegeți fișierele') }}</strong> {{ __('sau trageți-le aici') }}
                    </label>
                    <input class="sr-only" id="q-files" name="files[]" type="file" multiple accept="{{ implode(',', array_map(fn ($x) => '.'.$x, $exts)) }}" data-files>
                    <ul class="files" data-file-list aria-live="polite"></ul>
                    {!! $err('files') !!}
                    @foreach (\Illuminate\Support\Arr::flatten($bag->get('files.*')) as $m)<p class="err">{{ $m }}</p>@endforeach
                </div>
                <label class="check"><input type="checkbox" name="drawing_after_nda" value="1" @checked(old('drawing_after_nda'))> <span>{{ __('Desenul este confidențial: îl trimit după semnarea unui acord de confidențialitate (NDA).') }}</span></label>
            </fieldset>

            <fieldset class="wizard__step @if ($startStep === 4) is-active @endif" data-step="4">
                <legend class="sr-only">{{ __('Pasul 4 din 5: contact și livrare') }}</legend>
                <h2>{{ __('Cum vă contactăm') }}</h2>
                <div class="grid-2">
                    <div class="field"><label for="q-name">{{ __('Nume și prenume') }}</label><input class="input" id="q-name" name="name" autocomplete="name" required maxlength="120" value="{{ old('name') }}" {!! $e('name') !!}>{!! $err('name') !!}</div>
                    <div class="field"><label for="q-company">{{ __('Companie') }} <span class="opt">{{ __('(opțional)') }}</span></label><input class="input" id="q-company" name="company" autocomplete="organization" maxlength="160" value="{{ old('company') }}"></div>
                    <div class="field"><label for="q-email">{{ __('Email') }}</label><input class="input" id="q-email" name="email" type="email" autocomplete="email" required maxlength="190" value="{{ old('email') }}" {!! $e('email') !!}>{!! $err('email') !!}</div>
                    <div class="field"><label for="q-phone">{{ __('Telefon') }} <span class="opt">{{ __('(opțional)') }}</span></label><input class="input" id="q-phone" name="phone" type="tel" autocomplete="tel" maxlength="40" value="{{ old('phone') }}" {!! $e('phone') !!}>{!! $err('phone') !!}</div>
                    <div class="field"><label for="q-country">{{ __('Țara de livrare') }} <span class="opt">{{ __('(opțional)') }}</span></label>
                        <select class="select" id="q-country" name="delivery_country" {!! $e('delivery_country') !!}>
                            <option value="">{{ __('Alegeți') }}</option>
                            @foreach ($countries as $code => $n)<option value="{{ $code }}" @selected(old('delivery_country') === $code)>{{ $n }}</option>@endforeach
                        </select>{!! $err('delivery_country') !!}
                    </div>
                    <div class="field"><label for="q-city">{{ __('Localitate') }} <span class="opt">{{ __('(opțional)') }}</span></label><input class="input" id="q-city" name="city" autocomplete="address-level2" maxlength="120" value="{{ old('city') }}"></div>
                </div>
            </fieldset>

            <fieldset class="wizard__step @if ($startStep === 5) is-active @endif" data-step="5">
                <legend class="sr-only">{{ __('Pasul 5 din 5: revizuire și trimitere') }}</legend>
                <h2>{{ __('Verificați și trimiteți') }}</h2>
                <dl class="review" data-review></dl>
                <label class="check"><input type="checkbox" name="privacy" value="1" required @checked(old('privacy')) {!! $e('privacy') !!}> <span>{{ __('Am citit') }} <a href="{{ page_url('politica-de-confidentialitate') }}" target="_blank">{{ __('Politica de confidențialitate') }}</a> {{ __('și sunt de acord cu prelucrarea datelor pentru analiza cererii și pregătirea ofertei.') }}</span></label>
                {!! $err('privacy') !!}
                <label class="check"><input type="checkbox" name="marketing" value="1" @checked(old('marketing'))> <span>{{ __('Opțional: doresc să primesc ocazional informări comerciale. Mă pot dezabona oricând.') }}</span></label>
                <button class="btn" type="submit" data-submit>{{ __('Trimite cererea') }}</button>
            </fieldset>

            <div class="wizard__nav" data-wizard-nav hidden>
                <button class="btn btn--line" type="button" data-prev>{{ __('Înapoi') }}</button>
                <button class="btn" type="button" data-next>{{ __('Continuă') }}</button>
            </div>
        </form>

        <aside class="wizard__aside">
            <h2>{{ __('Ce urmează') }}</h2>
            <ol class="next-steps">
                <li><strong>{{ __('Primiți un număr de cerere') }}</strong><span>{{ __('Imediat, pe ecran și pe email, în limba acestei pagini.') }}</span></li>
                <li><strong>{{ __('Un inginer preia cererea') }}</strong><span>{{ __('Cererea ajunge la compania din grup care execută procesul; celelalte sunt implicate doar dacă reperul are nevoie de ele.') }}</span></li>
                <li><strong>{{ __('Analiza tehnică și oferta') }}</strong><span>{{ __('Vă contactăm dacă lipsesc date, apoi primiți propunerea tehnologică și oferta.') }}</span></li>
            </ol>
            @if (setting('company.phones'))
                <p class="small muted">{{ __('Preferați telefonul?') }}</p>
                <dl class="contact__list">
                    @foreach (setting('company.phones', []) as $p)
                        <div><dt>{{ __($p['label']) }}</dt><dd><a href="{{ tel_href($p['number']) }}" data-track="contact_click" data-track-label="telefon">{{ $p['number'] }}</a></dd></div>
                    @endforeach
                </dl>
            @endif
        </aside>
    </div>
</section>

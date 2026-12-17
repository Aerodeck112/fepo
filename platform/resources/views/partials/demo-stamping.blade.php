{{--
    Demonstrația „ștanțare progresivă” în 4 etape. Reperul este o consolă ilustrativă, nu o piesă de client.

    Fără JavaScript, cu „prefers-reduced-motion” sau „save-data”: cele 4 etape apar una sub alta, ca desene statice
    cu textul complet (alternativa HTML). Cu JavaScript: file (tabs) cu tastatură (săgeți, Home, End), atingere și clic.
    Nu interceptează derularea paginii și nu pornește nicio animație fără o acțiune a vizitatorului.
--}}
@php
    $demo = $tech->trData('demo');
    $stages = $demo['stages'] ?? [];
    $f = $demo['features'] ?? [];
    $parts = $demo['parts'] ?? [];
    $ops = $demo['ops'] ?? [];
    $fin = $demo['finish'] ?? [];
    $uid = 'demo-'.$tech->key;
    $ctaUrl = page_url('solicita-oferta').'?proces='.$tech->process.'&intrare=desen#formular';
@endphp
@if (count($stages) === 4)
<section class="demo on-dark" data-demo aria-labelledby="{{ $uid }}-t">
    <div class="wrap">
        <div class="demo__head">
            <h2 id="{{ $uid }}-t">{{ $demo['title'] }}</h2>
            @if (! empty($intro))<p class="lead">{{ $intro }}</p>@endif
            <p class="demo__label"><span class="badge">{{ $demo['label'] }}</span> {{ $demo['label_note'] }}</p>
        </div>

        <div class="demo__tabs" role="tablist" aria-label="{{ $demo['title'] }}" data-demo-tabs hidden>
            @foreach ($stages as $i => $s)
                <button type="button" role="tab" id="{{ $uid }}-tab{{ $i + 1 }}" aria-controls="{{ $uid }}-p{{ $i + 1 }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}">
                    <span class="demo__num">{{ sprintf('%02d', $i + 1) }}</span> {{ $s['title'] }}
                </button>
            @endforeach
        </div>

        <div class="demo__stages">
            {{-- 1. Desen și proiectare --}}
            <section class="demo__stage" id="{{ $uid }}-p1" aria-labelledby="{{ $uid }}-h1" data-stage="1">
                <div class="demo__fig">
                    <svg viewBox="0 0 640 300" role="img" aria-labelledby="{{ $uid }}-d1">
                        <title id="{{ $uid }}-d1">{{ $stages[0]['title'] }}: {{ implode(', ', $f) }}</title>
                        <g class="drw">
                            <path class="grid" d="M20 40H300M20 80H300M20 120H300M20 160H300M20 200H300M20 240H300M40 20V260M80 20V260M120 20V260M160 20V260M200 20V260M240 20V260M280 20V260"/>
                            <rect class="ln" data-f="outline" x="40" y="90" width="240" height="100"/>
                            <path class="ln dash" data-f="bend" d="M200 80V200"/>
                            <circle class="ln" data-f="hole" cx="80" cy="140" r="9"/>
                            <circle class="ln" data-f="hole" cx="140" cy="140" r="9"/>
                            <rect class="ln" data-f="slot" x="233" y="120" width="14" height="40" rx="7"/>
                            <path class="dim" d="M40 222H280M40 216V228M280 216V228M20 90V190M14 90H26M14 190H26"/>
                        </g>
                        <g class="iso">
                            <polygon class="face" data-f="outline" points="360,250 520,250 570,210 410,210"/>
                            <polygon class="face face--side" data-f="outline" points="520,250 520,170 570,130 570,210"/>
                            <path class="edge" data-f="bend" d="M520 250L570 210"/>
                            <ellipse class="hole" data-f="hole" cx="425" cy="230" rx="9" ry="5"/>
                            <ellipse class="hole" data-f="hole" cx="485" cy="230" rx="9" ry="5"/>
                            <polygon class="hole" data-f="slot" points="535,205 555,189 555,175 535,191"/>
                        </g>
                    </svg>
                    <div class="demo__ctrl" role="group" aria-label="{{ __('Caracteristici') }}" data-js-only>
                        @foreach ($f as $key => $label)
                            <button type="button" class="chip" aria-pressed="false" data-feature="{{ $key }}">{{ $label }}</button>
                        @endforeach
                    </div>
                    <ul class="demo__legend" data-no-js-only>@foreach ($f as $label)<li>{{ $label }}</li>@endforeach</ul>
                </div>
                <div class="demo__text">
                    <h3 id="{{ $uid }}-h1"><span class="demo__num">01</span> {{ $stages[0]['title'] }}</h3>
                    <p><strong>{{ __('Ce vedeți') }}:</strong> {{ $stages[0]['sees'] }}</p>
                    <p><strong>{{ __('Ce aflați') }}:</strong> {{ $stages[0]['learns'] }}</p>
                </div>
            </section>

            {{-- 2. Construcția ștanței --}}
            <section class="demo__stage" id="{{ $uid }}-p2" aria-labelledby="{{ $uid }}-h2" data-stage="2">
                <div class="demo__fig">
                    <svg viewBox="0 0 720 300" role="img" aria-labelledby="{{ $uid }}-d2" data-tool>
                        <title id="{{ $uid }}-d2">{{ $stages[1]['title'] }}: {{ implode(', ', $parts) }}</title>
                        <g class="tool">
                            <g data-part="guide"><rect class="pc pc--guide" x="74" y="90" width="16" height="170"/><rect class="pc pc--guide" x="450" y="90" width="16" height="170"/></g>
                            <g data-part="die"><rect class="pc pc--die" x="60" y="260" width="420" height="30"/><path class="cut" d="M150 260v8M220 260v8M290 260v8M360 260v8"/></g>
                            <g data-part="stripper" data-gap="86"><rect class="pc pc--strip" x="60" y="150" width="420" height="18"/></g>
                            <g data-part="punch" data-gap="150"><rect class="pc pc--holder" x="60" y="30" width="420" height="24"/><rect class="pc pc--punch" x="143" y="54" width="14" height="50"/><rect class="pc pc--punch" x="213" y="54" width="14" height="50"/><rect class="pc pc--punch" x="283" y="54" width="14" height="50"/><rect class="pc pc--punch" x="353" y="54" width="14" height="50"/></g>
                        </g>
                        <g class="tags">
                            <path d="M480 42H520M480 159H520M480 275H520M466 210H520"/>
                            <text x="528" y="46">{{ $parts['punch'] ?? '' }}</text>
                            <text x="528" y="163" data-tag="stripper">{{ $parts['stripper'] ?? '' }}</text>
                            <text x="528" y="279">{{ $parts['die'] ?? '' }}</text>
                            <text x="528" y="214">{{ $parts['guide'] ?? '' }}</text>
                        </g>
                    </svg>
                    <div class="demo__ctrl" data-js-only>
                        <label class="range"><span>{{ __('Vedere explodată') }}</span>
                            <input type="range" min="0" max="100" value="0" step="1" data-assemble aria-valuetext="0%">
                            <span>{{ __('Ștanță asamblată') }}</span></label>
                    </div>
                </div>
                <div class="demo__text">
                    <h3 id="{{ $uid }}-h2"><span class="demo__num">02</span> {{ $stages[1]['title'] }}</h3>
                    <p><strong>{{ __('Ce vedeți') }}:</strong> {{ $stages[1]['sees'] }}</p>
                    <p><strong>{{ __('Ce aflați') }}:</strong> {{ $stages[1]['learns'] }}</p>
                </div>
            </section>

            {{-- 3. Ștanțare progresivă --}}
            <section class="demo__stage" id="{{ $uid }}-p3" aria-labelledby="{{ $uid }}-h3" data-stage="3">
                <div class="demo__fig">
                    <svg viewBox="0 0 640 300" role="img" aria-labelledby="{{ $uid }}-d3" data-press>
                        <title id="{{ $uid }}-d3">{{ $stages[2]['title'] }}: {{ implode(' → ', $ops) }}</title>
                        <defs>
                            <clipPath id="{{ $uid }}-clip"><rect x="20" y="150" width="600" height="70"/></clipPath>
                            <g id="{{ $uid }}-cell">
                                <rect x="0" y="160" width="100" height="50" fill="#8b939a" stroke="#50565c"/>
                                <circle cx="10" cy="168" r="3" fill="#1a1c1e"/><circle cx="10" cy="202" r="3" fill="#1a1c1e"/>
                            </g>
                        </defs>
                        <g class="ops">
                            @foreach (array_values($ops) as $i => $op)
                                <text x="{{ 170 + $i * 100 }}" y="138" text-anchor="middle">{{ $op }}</text>
                            @endforeach
                        </g>
                        <g class="ram" data-ram><rect x="120" y="40" width="500" height="34"/>@for ($i = 0; $i < 5; $i++)<rect class="ram__p" x="{{ 163 + $i * 100 }}" y="74" width="14" height="40"/>@endfor</g>
                        <g clip-path="url(#{{ $uid }}-clip)">
                            <g data-strip>
                                @for ($i = 0; $i < 7; $i++)<use href="#{{ $uid }}-cell" x="{{ 20 + $i * 100 }}"/>@endfor
                                {{-- stările piesei pe stații: 1 pilotare, 2 perforare, 3 decupare, 4 îndoire, 5 separare --}}
                                <g class="pt">
                                    <rect x="140" y="168" width="60" height="34"/>
                                    <rect x="240" y="168" width="60" height="34"/><circle class="h" cx="255" cy="185" r="4"/><circle class="h" cx="272" cy="185" r="4"/>
                                    <rect x="340" y="168" width="60" height="34"/><circle class="h" cx="355" cy="185" r="4"/><circle class="h" cx="372" cy="185" r="4"/><rect class="h" x="388" y="176" width="5" height="18" rx="2.5"/>
                                    <rect x="440" y="168" width="60" height="34"/><circle class="h" cx="455" cy="185" r="4"/><circle class="h" cx="472" cy="185" r="4"/><rect class="bent" x="482" y="168" width="18" height="34"/>
                                    <rect class="gone" x="540" y="168" width="60" height="34"/>
                                </g>
                            </g>
                        </g>
                        <rect class="die" x="20" y="220" width="600" height="40"/>
                        <rect class="focus" data-focus-part x="136" y="164" width="68" height="42" rx="3"/>
                        <g class="out" data-out><rect x="548" y="270" width="44" height="14"/><rect class="bent" x="580" y="262" width="12" height="22"/></g>
                    </svg>
                    <div class="demo__ctrl" data-js-only>
                        <button type="button" class="btn btn--sm" data-stroke>{{ __('Cursa următoare') }}</button>
                        <button type="button" class="btn btn--sm btn--line" aria-pressed="false" data-play>{{ __('Pornește') }}</button>
                        <p class="demo__status" aria-live="polite" data-press-status></p>
                    </div>
                    <ol class="demo__legend" data-no-js-only>@foreach ($ops as $op)<li>{{ $op }}</li>@endforeach</ol>
                </div>
                <div class="demo__text">
                    <h3 id="{{ $uid }}-h3"><span class="demo__num">03</span> {{ $stages[2]['title'] }}</h3>
                    <p><strong>{{ __('Ce vedeți') }}:</strong> {{ $stages[2]['sees'] }}</p>
                    <p><strong>{{ __('Ce aflați') }}:</strong> {{ $stages[2]['learns'] }}</p>
                </div>
            </section>

            {{-- 4. Finisare și control --}}
            <section class="demo__stage" id="{{ $uid }}-p4" aria-labelledby="{{ $uid }}-h4" data-stage="4">
                <div class="demo__fig demo__fig--split">
                    <svg viewBox="300 110 320 170" role="img" aria-labelledby="{{ $uid }}-d4" data-compare>
                        <title id="{{ $uid }}-d4">{{ $fin['before'] ?? '' }} / {{ $fin['after'] ?? '' }}</title>
                        <defs>
                            <linearGradient id="{{ $uid }}-steel" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#9aa0a6"/><stop offset=".55" stop-color="#6f757b"/><stop offset="1" stop-color="#4c5156"/></linearGradient>
                            <linearGradient id="{{ $uid }}-zinc" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#eef3f7"/><stop offset=".45" stop-color="#b9c8d4"/><stop offset=".7" stop-color="#dfe7ee"/><stop offset="1" stop-color="#8fa3b3"/></linearGradient>
                            <clipPath id="{{ $uid }}-after"><rect data-after-clip x="465" y="100" width="200" height="200"/></clipPath>
                            <g id="{{ $uid }}-part">
                                <polygon points="360,250 520,250 570,210 410,210"/>
                                <polygon points="520,250 520,170 570,130 570,210" opacity=".85"/>
                            </g>
                        </defs>
                        <use href="#{{ $uid }}-part" fill="url(#{{ $uid }}-steel)"/>
                        <use href="#{{ $uid }}-part" fill="url(#{{ $uid }}-zinc)" clip-path="url(#{{ $uid }}-after)"/>
                        <g class="iso-holes"><ellipse cx="425" cy="230" rx="9" ry="5"/><ellipse cx="485" cy="230" rx="9" ry="5"/><polygon points="535,205 555,189 555,175 535,191"/></g>
                        <path class="split" data-split d="M465 110V280"/>
                        <text class="cap" x="310" y="130">{{ $fin['before'] ?? '' }}</text>
                        <text class="cap" x="610" y="130" text-anchor="end">{{ $fin['after'] ?? '' }}</text>
                    </svg>
                    <div class="demo__ctrl" data-js-only>
                        <label class="range"><span>{{ $fin['before'] ?? '' }}</span>
                            <input type="range" min="0" max="100" value="50" step="1" data-compare-range aria-valuetext="50%">
                            <span>{{ $fin['after'] ?? '' }}</span></label>
                    </div>
                    <table class="ctrl-sheet">
                        <caption>{{ $fin['control'] ?? '' }}</caption>
                        <tbody>@foreach ($fin['control_rows'] ?? [] as $row)<tr><th scope="row">{{ $row }}</th><td><span aria-hidden="true">✓</span> {{ __('verificat') }}</td></tr>@endforeach</tbody>
                    </table>
                </div>
                <div class="demo__text">
                    <h3 id="{{ $uid }}-h4"><span class="demo__num">04</span> {{ $stages[3]['title'] }}</h3>
                    <p><strong>{{ __('Ce vedeți') }}:</strong> {{ $stages[3]['sees'] }}</p>
                    <p><strong>{{ __('Ce aflați') }}:</strong> {{ $stages[3]['learns'] }}</p>
                </div>
            </section>
        </div>

        <div class="demo__nav" data-js-only>
            <button type="button" class="btn btn--sm btn--line" data-demo-prev>{{ __('Etapa anterioară') }}</button>
            <button type="button" class="btn btn--sm btn--line" data-demo-next>{{ __('Etapa următoare') }}</button>
        </div>
        <div class="btn-row demo__cta">
            <a class="btn" href="{{ $ctaUrl }}" data-track="cta_click" data-track-label="demo_piesa_similara">{{ $demo['cta'] }}</a>
            @if (! empty($moreUrl))<a class="btn btn--line" href="{{ $moreUrl }}">{{ $tech->tr('nav') ?: $tech->tr('title') }} →</a>@endif
        </div>
    </div>
</section>
@endif

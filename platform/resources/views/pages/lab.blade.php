{{--
    FEPO Engineering Lab — vizualizator 3D demonstrativ (ștanță ilustrativă).
    Tot textul este randat pe server (liste, ghid, glosar) și rămâne utilizabil fără JS și fără WebGL;
    JS-ul (resources/js/lab/lab.js) citește aceleași date din #lab-data și adaugă interacțiunea.
--}}
@extends('layouts.site')

@push('head')
    @vite(['resources/css/lab.css', 'resources/js/lab/lab.js'])
@endpush

@php
    $ui = $lab['ui'];
    $poster = fn (string $f) => asset('img/lab/'.$f).'?v='.(@filemtime(public_path('img/lab/'.$f)) ?: 1);
    $hasAvif = is_file(public_path('img/lab/die-poster.avif'));
    $n = fn (int $i) => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $keys = array_keys($lab['components']);
    $ico = [
        'play' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg>',
        'pause' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h4v14H7zM13 5h4v14h-4z" fill="currentColor"/></svg>',
        'prev' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5h2.5v14H6zM19 5.5v13l-9.5-6.5z" fill="currentColor"/></svg>',
        'next' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15.500 5H18v14h-2.500zM5 5.500v13l9.500-6.500z" fill="currentColor"/></svg>',
        'explode' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 5.500h14v3H5zM5 10.500h14v3H5zM5 15.500h14v3H5z"/></svg>',
        'wire' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 3.500l7.500 4.200v8.600L12 20.500l-7.500-4.200V7.700zM12 12l7.500-4.300M12 12v8.500M12 12L4.500 7.700"/></svg>',
        'section' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M4.500 6.500h8v11h-8z"/><path d="M12.500 6.500l7-2.500v11l-7 2.500" stroke-dasharray="2.200 2.200"/><path d="M6.500 15.500l4-4M6.500 11.500l3-3M9 15.500l1.500-1.500" stroke-width="1.200"/></svg>',
        'reset' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12a7 7 0 1 0 2.200-5.100"/><path d="M4.500 4.500v4h4"/></svg>',
        'tour' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.600" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-4.500L21 9l-9 4.500z"/><path d="M7 11.500v4.200c1.300 1.200 3 1.800 5 1.800s3.700-.6 5-1.800v-4.200"/><path d="M21 9v5"/></svg>',
        'close' => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.800" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>',
    ];
@endphp

@section('content')
    @include('partials.page-head', ['title' => $lab['title'], 'lead' => $lab['lead'], 'crumbs' => $crumbs])

    <div class="lab" data-lab data-lab-mode="static">
        <section class="lab-app" aria-label="{{ $ui['viewer_label'] }}">
            <div class="lab-wrap">
                <p class="lab-notice" role="note">
                    <strong>{{ $lab['notice_title'] }}.</strong> {{ $lab['notice'] }}
                </p>

                <div class="lab-layout">
                    <div class="lab-main">
                        <div class="lab-stage" data-lab-stage tabindex="0" role="group" aria-label="{{ $ui['viewer_label'] }}" aria-describedby="lab-help">
                            <picture class="lab-stage__poster">
                                @if ($hasAvif)<source type="image/avif" srcset="{{ $poster('die-poster.avif') }} 1x, {{ $poster('die-poster@2x.avif') }} 2x">@endif
                                <source type="image/webp" srcset="{{ $poster('die-poster.webp') }} 1x, {{ $poster('die-poster@2x.webp') }} 2x">
                                <img src="{{ $poster('die-poster.webp') }}" width="1200" height="900" alt="{{ $ui['poster_alt'] }}" decoding="async">
                            </picture>
                            <div class="lab-hotspots" data-lab-hotspots></div>

                            <div class="lab-stage__top">
                                <button type="button" class="lab-btn lab-btn--tour" data-lab-tour-toggle aria-expanded="false" aria-controls="lab-tour">
                                    {!! $ico['tour'] !!}<span>{{ $ui['tour'] }}</span>
                                </button>
                                <p class="lab-chip" data-lab-phase-chip hidden><span class="lab-chip__k">{{ $ui['phase'] }}</span> <span data-lab-phase-name>{{ $lab['phases'][0]['title'] }}</span></p>
                            </div>
                            <p class="lab-stage__status" data-lab-status role="status" aria-live="polite"></p>

                            <div class="lab-tour" id="lab-tour" data-lab-tour hidden>
                                <p class="lab-tour__count" data-lab-tour-count></p>
                                <h2 class="lab-tour__title" data-lab-tour-title tabindex="-1"></h2>
                                <p class="lab-tour__body" data-lab-tour-body></p>
                                <div class="lab-tour__nav">
                                    <button type="button" class="lab-btn" data-lab-tour-prev>{{ $ui['tour_prev'] }}</button>
                                    <button type="button" class="lab-btn lab-btn--primary" data-lab-tour-next>{{ $ui['tour_next'] }}</button>
                                    <button type="button" class="lab-btn lab-btn--icon lab-tour__close" data-lab-tour-close aria-label="{{ $ui['tour_exit'] }}" title="{{ $ui['tour_exit'] }}">{!! $ico['close'] !!}</button>
                                </div>
                            </div>
                        </div>
                        <p class="lab-help" id="lab-help">{{ $ui['viewer_help'] }}</p>
                        <p class="lab-fallback" data-lab-fallback hidden>{{ $ui['fallback'] }}</p>

                        <div class="lab-controls" data-lab-controls>
                            <div class="lab-group lab-group--cycle" role="group" aria-label="{{ $ui['cycle'] }}">
                                <span class="lab-group__label">{{ $ui['cycle'] }}</span>
                                <div class="lab-row">
                                    <button type="button" class="lab-btn lab-btn--icon" data-lab-step="-1" aria-label="{{ $ui['prev_phase'] }}" title="{{ $ui['prev_phase'] }}" disabled>{!! $ico['prev'] !!}</button>
                                    <button type="button" class="lab-btn lab-btn--icon lab-btn--primary" data-lab-play aria-pressed="false" aria-label="{{ $ui['play'] }}" title="{{ $ui['play'] }}" data-label-play="{{ $ui['play'] }}" data-label-pause="{{ $ui['pause'] }}" disabled>
                                        <span class="lab-ico-play">{!! $ico['play'] !!}</span><span class="lab-ico-pause">{!! $ico['pause'] !!}</span>
                                    </button>
                                    <button type="button" class="lab-btn lab-btn--icon" data-lab-step="1" aria-label="{{ $ui['next_phase'] }}" title="{{ $ui['next_phase'] }}" disabled>{!! $ico['next'] !!}</button>
                                    <label class="lab-select">
                                        <span>{{ $ui['speed'] }}</span>
                                        <select data-lab-speed disabled>
                                            @foreach (['0.25', '0.5', '1', '1.5', '2'] as $sp)
                                                <option value="{{ $sp }}" @selected($sp === '1')>{{ $sp }}×</option>
                                            @endforeach
                                        </select>
                                    </label>
                                </div>
                            </div>
                            <div class="lab-group lab-group--view" role="group" aria-label="{{ $ui['view'] }}">
                                <span class="lab-group__label">{{ $ui['view'] }}</span>
                                <div class="lab-row">
                                    <button type="button" class="lab-btn" data-lab-toggle="explode" aria-pressed="false" disabled>{!! $ico['explode'] !!}<span>{{ $ui['explode'] }}</span></button>
                                    <label class="lab-range">
                                        <span class="lab-sr">{{ $ui['explode_amount'] }}</span>
                                        <input type="range" min="0" max="100" step="1" value="0" data-lab-explode aria-label="{{ $ui['explode_amount'] }}" disabled>
                                    </label>
                                    <button type="button" class="lab-btn" data-lab-toggle="wire" aria-pressed="false" disabled>{!! $ico['wire'] !!}<span>{{ $ui['wireframe'] }}</span></button>
                                    <button type="button" class="lab-btn" data-lab-toggle="section" aria-pressed="false" disabled>{!! $ico['section'] !!}<span>{{ $ui['section'] }}</span></button>
                                    <button type="button" class="lab-btn lab-btn--icon" data-lab-reset aria-label="{{ $ui['reset'] }}" title="{{ $ui['reset'] }}" disabled>{!! $ico['reset'] !!}</button>
                                </div>
                            </div>
                        </div>

                        <ol class="lab-phases" data-lab-phases aria-label="{{ $ui['cycle'] }}">
                            @foreach ($lab['phases'] as $i => $ph)
                                <li><button type="button" class="lab-phase" data-lab-phase="{{ $i }}" @if ($i === 0) aria-current="step" @endif disabled><span class="lab-phase__n">{{ $i + 1 }}</span><span class="lab-phase__t">{{ $ph['title'] }}</span></button></li>
                            @endforeach
                        </ol>
                        <p class="lab-phase-text" data-lab-phase-text>{{ $lab['phases'][0]['text'] }}</p>
                    </div>

                    <aside class="lab-side" aria-label="{{ $ui['components'] }}">
                        <h2 class="lab-side__title">{{ $ui['components'] }}</h2>
                        <p class="lab-side__hint">{{ $ui['components_hint'] }}</p>
                        <ol class="lab-parts" data-lab-parts>
                            @foreach ($lab['components'] as $key => $c)
                                <li><button type="button" class="lab-part" data-lab-part="{{ $key }}" aria-pressed="false" aria-controls="lab-info"><span class="lab-part__n">{{ $n($loop->index) }}</span><span class="lab-part__t">{{ $c['title'] }}</span></button></li>
                            @endforeach
                        </ol>
                        <div class="lab-info" id="lab-info" data-lab-info aria-live="polite">
                            <p class="lab-info__empty" data-lab-info-empty>{{ $ui['info_empty'] }}</p>
                            <div class="lab-info__card" data-lab-info-card hidden>
                                <p class="lab-info__n" data-lab-info-n></p>
                                <h3 class="lab-info__title" data-lab-info-title></h3>
                                <p class="lab-info__summary" data-lab-info-summary></p>
                                <p class="lab-info__body" data-lab-info-body></p>
                                <button type="button" class="lab-btn lab-btn--ghost" data-lab-deselect>{{ $ui['deselect'] }}</button>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="lab-sec" aria-labelledby="lab-h-cycle">
            <div class="lab-wrap">
                <header class="lab-sec__head">
                    <h2 id="lab-h-cycle">{{ $ui['h_cycle'] }}</h2>
                    <p>{{ $ui['h_cycle_lead'] }}</p>
                </header>
                <ol class="lab-steps">
                    @foreach ($lab['phases'] as $i => $ph)
                        <li><span class="lab-steps__n">{{ $n($i) }}</span><h3>{{ $ph['title'] }}</h3><p>{{ $ph['text'] }}</p></li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="lab-sec lab-sec--alt" aria-labelledby="lab-h-components">
            <div class="lab-wrap">
                <header class="lab-sec__head">
                    <h2 id="lab-h-components">{{ $ui['h_components'] }}</h2>
                    <p>{{ $ui['h_components_lead'] }}</p>
                </header>
                <ol class="lab-cards">
                    @foreach ($lab['components'] as $key => $c)
                        <li id="lab-c-{{ $key }}"><span class="lab-cards__n">{{ $n($loop->index) }}</span><h3>{{ $c['title'] }}</h3><p class="lab-cards__s">{{ $c['summary'] }}</p><p>{{ $c['body'] }}</p></li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="lab-sec" aria-labelledby="lab-h-tour">
            <div class="lab-wrap lab-wrap--narrow">
                <header class="lab-sec__head">
                    <h2 id="lab-h-tour">{{ $ui['h_tour'] }}</h2>
                </header>
                <ol class="lab-guide">
                    @foreach ($lab['tour'] as $i => $t)
                        <li><h3>{{ $t['title'] }}</h3><p>{{ $t['body'] }}</p></li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="lab-sec lab-sec--alt" id="glosar" aria-labelledby="lab-h-glossary">
            <div class="lab-wrap lab-wrap--narrow">
                <header class="lab-sec__head">
                    <h2 id="lab-h-glossary">{{ $ui['h_glossary'] }}</h2>
                    <p>{{ $ui['h_glossary_lead'] }}</p>
                </header>
                <dl class="lab-glossary">
                    @foreach ($lab['glossary'] as $g)
                        <div><dt>{{ $g['term'] }}</dt><dd>{{ $g['text'] }}</dd></div>
                    @endforeach
                </dl>
                <p class="lab-notice lab-notice--end" role="note"><strong>{{ $lab['notice_title'] }}.</strong> {{ $lab['notice'] }}</p>
            </div>
        </section>
    </div>

    <script type="application/json" id="lab-data" nonce="{{ csp_nonce() }}">{!! json_encode($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

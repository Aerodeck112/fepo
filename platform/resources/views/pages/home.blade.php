@extends('layouts.site')
@php
    $sections = collect($data['sections'] ?? []);
    $scene = $sections->firstWhere('type', 'scene')['data'] ?? [];
    $phases = array_values(array_filter($scene['items'] ?? [], fn ($i) => ! empty($i['title'])));
    $fallback = media_named('stanta-progresiva-elemente-metalice-izometric.jpg');
    $hasLab = setting('lab.enabled', true) && view()->exists('partials.hero-die');
    $animated = $hasLab && $phases && setting('hero.animation_enabled', true); // oprită din administrare → doar posterul static
@endphp
@section('content')
    <section class="hero on-dark" aria-labelledby="hero-title" data-hero-scroll @if ($animated) style="--phases: {{ count($phases) }}" @else data-hero-static @endif>
        <div class="hero__sticky">
            <div class="hero__stage">
                @if ($hasLab)
                    @include('partials.hero-die', ['heroDieStatic' => ! $animated])
                @elseif ($fallback)
                    <figure class="hero__photo"><x-img :media="$fallback" sizes="(max-width: 900px) 100vw, 60vw" :eager="true" /></figure>
                @endif
            </div>
            <div class="wrap hero__in">
                <div class="hero__text">
                    <h1 id="hero-title">{{ $data['title'] }}</h1>
                    @if (! empty($data['lead']))<p class="lead">{{ $data['lead'] }}</p>@endif
                    <div class="btn-row">
                        <a class="btn" href="{{ lroute('lab') }}" data-track="cta_click" data-track-label="hero_lab" data-magnetic>{{ __('Descoperă tehnologia') }}</a>
                        <a class="btn btn--line" href="{{ page_url('solicita-oferta') }}" data-track="cta_click" data-track-label="hero_oferta" data-magnetic>{{ __('Solicită o ofertă') }}</a>
                    </div>
                </div>
                @if ($animated)
                    <div class="hero__phases" data-hero-phases aria-hidden="true">
                        <ol>
                            @foreach ($phases as $i => $p)
                                <li @class(['is-on' => $i === 0]) data-phase="{{ $i }}"><b>{{ $p['title'] }}</b><span>{{ $p['text'] ?? '' }}</span></li>
                            @endforeach
                        </ol>
                        <div class="hero__dim"><i data-hero-progress></i><span data-hero-count>1 / {{ count($phases) }}</span></div>
                    </div>
                @endif
            </div>
            @if (! empty($scene['note']) && $hasLab)<p class="hero__note">{{ $scene['note'] }}</p>@endif
            <a class="hero__scroll" href="#inginerie"><span class="sr-only">{{ __('Derulează') }}</span><svg viewBox="0 0 16 44" aria-hidden="true"><path d="M8 0v40M2 34l6 7 6-7" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a>
        </div>
    </section>
    @foreach ($sections as $s)
        @continue($s['type'] === 'scene')
        @php $view = view()->exists('pages.home.'.$s['type']) ? 'pages.home.'.$s['type'] : (view()->exists('sections.'.$s['type']) ? 'sections.'.$s['type'] : null); @endphp
        @if ($view)@include($view, ['d' => $s['data'] ?? [], 'tone' => 'sec--white'])@endif
    @endforeach
@endsection

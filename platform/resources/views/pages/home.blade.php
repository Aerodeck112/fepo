@extends('layouts.site')
@php
    $quote = page_url('solicita-oferta');
    $hero = media_named('hala-prese.jpg');
@endphp
@section('content')
    <section class="hero on-dark" aria-labelledby="hero-title">
        <div class="wrap hero__in">
            <div class="hero__text">
                <p class="eyebrow">ARGENTO GROUP</p>
                <h1 id="hero-title">{{ $data['title'] }}</h1>
                @if (! empty($data['lead']))<p class="lead">{{ $data['lead'] }}</p>@endif
                <div class="btn-row">
                    <a class="btn" href="{{ $quote }}?intrare=desen#formular" data-track="cta_click" data-track-label="hero_desen">{{ __('Am un desen') }}</a>
                    <a class="btn btn--line" href="{{ $quote }}?intrare=proiectare#formular" data-track="cta_click" data-track-label="hero_proiectare">{{ __('Am nevoie de proiectare') }}</a>
                </div>
            </div>
            @if ($hero)<figure class="hero__media"><x-img :media="$hero" sizes="(max-width: 900px) 100vw, 50vw" :eager="true" /></figure>@endif
        </div>
        <svg class="hero__strip" viewBox="0 0 1200 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8H1200M0 32H1200"/><g class="strip-holes">@for ($i = -1; $i < 25; $i++)<circle cx="{{ 25 + $i * 50 }}" cy="20" r="4"/>@endfor</g><rect class="strip-punch" x="592" y="0" width="16" height="12"/></svg>
    </section>
    @include('partials.sections', ['sections' => $data['sections'] ?? []])
@endsection
@push('end')
    @vite('resources/js/demo.js')
@endpush

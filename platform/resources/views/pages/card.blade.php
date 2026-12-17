@extends('layouts.site')
@section('content')
@php
    $phones = setting('company.phones', []);
    $email = setting('company.emails', [])[0]['email'] ?? null;
@endphp
@include('partials.page-head', ['title' => $person['name'], 'lead' => trim(__($person['role'] ?? '').' · ARGENTO GROUP', ' ·'), 'crumbs' => [[$person['name'], null]]])
<section class="sec sec--white vcard-page">
    <div class="wrap">
        <div class="vcard">
            @if ($photo)
                <x-img :media="$photo" class="vcard__photo" sizes="160px" />
            @endif
            <ul class="vcard__links">
                @if (! empty($person['vcard']))
                    <li><a class="btn" href="{{ safe_url($person['vcard']) }}" rel="noopener" data-track="contact_click" data-track-label="vcard">{{ __('Salvează contactul') }}</a></li>
                @endif
                @foreach ($phones as $p)
                    <li><a class="btn btn--line" href="{{ tel_href($p['number']) }}" data-track="contact_click" data-track-label="telefon">{{ $p['number'] }}</a></li>
                @endforeach
                @if ($email)
                    <li><a class="btn btn--line" href="mailto:{{ $email }}" data-track="contact_click" data-track-label="email">{{ $email }}</a></li>
                @endif
                <li><a class="btn btn--line" href="{{ lurl('/') }}">{{ __('Site web') }}</a></li>
                @foreach (['facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $net => $label)
                    @if (setting('social.'.$net))<li><a class="btn btn--line" href="{{ safe_url(setting('social.'.$net)) }}" rel="noopener" target="_blank" data-track="contact_click" data-track-label="{{ $net }}">{{ $label }}</a></li>@endif
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endsection

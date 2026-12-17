@php
    $siteName = setting('seo.site_name', 'ARGENTO GROUP');
    $metaTitle = $metaTitle ?? $siteName;
    $metaDescription = $metaDescription ?? lsetting('seo.default_description');
    $canonical = $canonical ?? url()->current();
    $ogImage = media_item($ogImageId ?? null) ?? media_item(setting('seo.default_og_image_id'));
    $logoDark = media_item(setting('company.logo_dark_id'));
    $gsc = setting('google.gsc_verification');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js{{ setting('motion.enabled', true) ? '' : ' motion-reduce motion-off' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle }}</title>
    @if ($metaDescription)<meta name="description" content="{{ $metaDescription }}">@endif
    <link rel="canonical" href="{{ $canonical }}">
    @if (! empty($noindex))<meta name="robots" content="noindex, nofollow">@endif
    @if ($gsc && preg_match('/^[A-Za-z0-9_\-]{10,100}$/', $gsc))<meta name="google-site-verification" content="{{ $gsc }}">@endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    @if ($metaDescription)<meta property="og:description" content="{{ $metaDescription }}">@endif
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ config('fepo.locales.'.app()->getLocale().'.og', 'ro_RO') }}">
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage->variantUrl(1200, 'webp') }}"><meta property="og:image:alt" content="{{ $ogImage->altText() }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0F1011">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @php $alternates = $alternates ?? []; @endphp
    @if (count($alternates) > 1)
        @foreach ($alternates as $code => $href)<link rel="alternate" hreflang="{{ $code }}" href="{{ $href }}">
        @endforeach
        @if (isset($alternates[\App\Support\Locales::default()]))<link rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Support\Locales::default()] }}">@endif
    @endif
    <script nonce="{{ csp_nonce() }}">(function(d){d.classList.replace('no-js','js');if(window.matchMedia&&(matchMedia('(prefers-reduced-motion: reduce)').matches||(navigator.connection&&navigator.connection.saveData)))d.classList.add('motion-reduce');})(document.documentElement);</script>
    {{-- fonturile titlurilor și textului: preîncărcate, ca primul ecran să nu se rearanjeze la schimbarea fontului (CLS) --}}
    @php
        $fonts = ['node_modules/@fontsource/bebas-neue/files/bebas-neue-latin-400-normal.woff2', 'node_modules/@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2',
            app()->getLocale() === 'bg' ? 'node_modules/@fontsource-variable/montserrat/files/montserrat-cyrillic-wght-normal.woff2' : 'node_modules/@fontsource-variable/montserrat/files/montserrat-latin-ext-wght-normal.woff2'];
    @endphp
    @foreach ($fonts as $f)@php try { $fu = \Illuminate\Support\Facades\Vite::asset($f); } catch (\Throwable) { $fu = null; } @endphp
        @if ($fu)<link rel="preload" href="{{ $fu }}" as="font" type="font/woff2" crossorigin>@endif
    @endforeach
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <script type="application/ld+json" nonce="{{ csp_nonce() }}">{!! json_encode(\App\Support\StructuredData::organization(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @foreach (($structured ?? []) as $sd)
        <script type="application/ld+json" nonce="{{ csp_nonce() }}">{!! json_encode($sd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endforeach
    <script type="application/json" id="arg-i18n">{!! json_encode(\App\Support\JsStrings::all(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/json" id="arg-config">{!! json_encode(\App\Support\TagConfig::public(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body class="{{ $bodyClass ?? '' }}">
    <a class="skip-link" href="#continut">{{ __('Sari la conținut') }}</a>
    @include('partials.header', ['logo' => $logoDark, 'alternates' => $alternates])
    <main id="continut" tabindex="-1">
        @yield('content')
    </main>
    @include('partials.footer', ['logo' => $logoDark])
    @include('partials.consent')
    @include('partials.assistant')
    @stack('end')
</body>
</html>

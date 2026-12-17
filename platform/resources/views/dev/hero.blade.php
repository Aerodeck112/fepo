{{-- Previzualizare internă a scenei hero (doar cu APP_DEBUG=true): /_dev/hero --}}
<!DOCTYPE html>
<html lang="ro" class="js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Hero die – previzualizare</title>
    @stack('head')
    @vite(['resources/css/hero-die.css', 'resources/js/lab/hero.js', 'resources/css/lab-dev.css'])
</head>
<body class="dev-hero">
    <section class="dev-hero__scroll" data-hero-scroll>
        <div class="dev-hero__sticky">
            @include('partials.hero-die')
            <p class="dev-hero__caption" data-dev-caption>cad</p>
        </div>
    </section>
    <section class="dev-hero__after"><p>Sfârșitul secvenței.</p></section>
</body>
</html>

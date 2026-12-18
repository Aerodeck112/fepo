{{--
    Scena 3D din hero: ștanță ilustrativă (model demonstrativ, nu un produs FEPO real).
    Conține doar elementul-scenă; <canvas> este creat de JS (resources/js/lab/hero.js), încărcat leneș.
    Posterul static este afișat imediat și rămâne ca variantă fără JS / fără WebGL / mișcare redusă.

    Folosire:  <section data-hero-scroll style="height:300vh"><div style="position:sticky;top:0;height:100vh">@include('partials.hero-die')</div></section>
    Parametri opționali: $heroDieAlt (text alternativ), $heroDiePriority (false → imaginea se încarcă leneș),
    $heroDieStatic (true → doar posterul: scena 3D nu se încarcă deloc; setarea `hero.animation_enabled` din administrare).
--}}
@php
    $heroDieStatic = $heroDieStatic ?? false;
    $heroDieAlt = $heroDieAlt ?? ($heroDieStatic
        ? __('Ilustrație 3D a unei ștanțe progresive: placă de bază, placă activă, patru coloane de ghidare, placă de desprindere cu arcuri, placă port-poanson și placă superioară cu cep de prindere. Model demonstrativ.')
        : null);
    $heroDieAlt = $heroDieAlt ?? __('Ilustrație 3D a unei ștanțe progresive: placă de bază, placă activă, patru coloane de ghidare, placă de desprindere cu arcuri, placă port-poanson și placă superioară cu cep de prindere. La derulare, modelul trece din contur CAD în metal, se desface în componente, se reasamblează, apoi banda de tablă avansează și presa execută o cursă din care rezultă piesa finită. Model demonstrativ.');
    $heroDiePriority = $heroDiePriority ?? true;
    $p = fn (string $f) => asset('img/lab/'.$f).'?v='.(@filemtime(public_path('img/lab/'.$f)) ?: 1);
    $hasAvif = is_file(public_path('img/lab/die-poster.avif'));
@endphp
@once
    @push('head')
        @vite($heroDieStatic ? ['resources/css/hero-die.css'] : ['resources/css/hero-die.css', 'resources/js/lab/hero.js'])
    @endpush
@endonce
<div class="hero-die" data-hero-die data-hero-state="poster" @if ($heroDieStatic) data-hero-manual data-hero-static @endif>
    <picture class="hero-die__poster">
        @if ($hasAvif)<source type="image/avif" srcset="{{ $p('die-poster.avif') }} 1x, {{ $p('die-poster@2x.avif') }} 2x">@endif
        <source type="image/webp" srcset="{{ $p('die-poster.webp') }} 1x, {{ $p('die-poster@2x.webp') }} 2x">
        <img src="{{ $p('die-poster.webp') }}" width="1200" height="900" alt="" @if ($heroDiePriority) fetchpriority="high" @else loading="lazy" @endif decoding="async">
    </picture>
    <p class="hero-die__alt">{{ $heroDieAlt }}</p>
</div>

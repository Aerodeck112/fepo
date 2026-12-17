@extends('layouts.site')
@php
    use App\Support\Claims;
    $quote = page_url('solicita-oferta');
    $q = fn ($entry) => $quote.'?proces='.$tech->process.'&intrare='.$entry.'#formular';
    // Fotografiile fiecărei tehnologii (doar imagini reale din biblioteca media; lipsa unei imagini ascunde cadrul).
    $photos = [
        'stantare-progresiva' => ['stanta-progresiva.jpg', 'piese-perforate.jpg', 'rulou-tabla.jpg'],
        'proiectare-stante' => ['stanta-proiect-3d.jpg', 'stanta-progresiva.jpg', null],
        'productie-piese' => ['hala-prese.jpg', 'piese-perforate.jpg', 'rulou-tabla.jpg'],
        'zincare-electrolitica' => ['linia-zincare-bai.jpg', 'centrifuge-top-coating.jpg', 'laborator-chimic.jpg'],
    ][$tech->key] ?? [null, null, null];
    [$photoTool, $photoParts, $photoCoil] = array_map(fn ($f) => $f ? media_named($f) : null, $photos);
    // Unde nu există fotografie reală, pagina folosește o ilustrație tehnică animată (resources/views/illus).
    [$illTool, $illParts, $illCoil] = [
        'proiectare-stante' => [null, null, 'strip-layout'],
        'prelucrari-cnc' => ['cnc-lathe', 'cnc-mill', 'drawing'],
        'electroeroziune' => ['edm-wire', 'edm-sinker', 'drawing'],
    ][$tech->key] ?? [null, null, null];
    $illTool = $photoTool ? null : ($illTool ?? 'drawing');
    $illParts = $photoParts ? null : ($illParts ?? 'drawing');
    $illCoil = $photoCoil ? null : $illCoil;
    // Rândurile tabelului de limite: valoarea apare doar dacă afirmația din registru este aprobată (sau în previzualizarea de staging).
    $capRows = array_filter(array_map(fn ($r) => ['label' => $r[0], 'c' => Claims::show($r[1])], [
        'stantare-progresiva' => [[__('Forța preselor'), 'stantare.prese']],
        'zincare-electrolitica' => [[__('Gabarit maxim pe dispozitiv'), 'zincare.gabarit'], [__('Încărcare maximă în tambur'), 'zincare.tambur']],
    ][$tech->key] ?? []), fn ($r) => $r['c']);
    $a = $answers;
    // Galerii cu fotografiile reale din arhiva site-ului vechi (lipsa fișierelor ascunde secțiunea).
    $gallery = [
        'proiectare-stante' => [__('Ștanțe executate în grup'), __('Ștanța progresivă și matrița pentru balamaua „Balama 100”, după execuție.'),
            ['stanta-balama-1.jpg', 'stanta-balama-2.jpg', 'stanta-balama-3.jpg', 'stanta-balama-4.jpg', 'matrita-balama-1.jpg', 'matrita-balama-2.jpg']],
        'productie-piese' => [__('Din producția noastră'), __('Elemente de fixare pentru panouri fotovoltaice, ștanțate și zincate în grup.'),
            ['fixare-fv-carlig-tigla.jpg', 'fixare-fv-carlig-profil.jpg', 'fixare-fv-prindere-panou.jpg', 'fixare-fv-prindere-profil.jpg']],
        'zincare-electrolitica' => [__('Linia de zincare în imagini'), __('Procesul monitorizat electronic, piese mici zincate în tambur și pasivări în culori diferite.'),
            ['zincare-panou-comanda.jpg', 'zincare-piulite-tambur.jpg', 'zincare-piese-stantate.jpg', 'zincare-pasivare-culori.jpg']],
    ][$tech->key] ?? null;
    $galleryIds = $gallery ? array_values(array_filter(array_map(fn ($f) => media_named($f)?->id, $gallery[2]))) : [];
@endphp
@section('content')
    <header @class(["page-head", "page-head--tech", "on-dark", "page-head--illus" => ! $photoTool && $illTool])>
        <div class="wrap">
            <nav class="crumbs" aria-label="{{ __('Fir de navigare') }}">
                <ol><li><a href="{{ lurl('/') }}">{{ __('Acasă') }}</a></li><li><span aria-current="page">{{ $tech->tr('title') }}</span></li></ol>
            </nav>
            <p class="eyebrow">{{ __('Tehnologie') }}</p>
            <h1>{{ $tech->tr('title') }}</h1>
            <p class="lead">{{ $tech->tr('lead') }}</p>
            <div class="btn-row">
                <a class="btn" href="{{ $q('desen') }}" data-track="cta_click" data-track-label="tehnologie_desen">{{ __('Trimite desenul') }}</a>
                <a class="btn btn--line" href="#demonstratie">{{ __('Vezi cum funcționează') }}</a>
            </div>
            @if (Claims::preview())<p class="preview-note">{{ __('Previzualizare staging: valorile marcate „de validat” nu apar pe site-ul public.') }}</p>@endif
        </div>
        @if ($photoTool)<figure class="page-head__photo"><x-img :media="$photoTool" sizes="(max-width: 900px) 100vw, 45vw" /></figure>@elseif ($illTool)<x-illus :name="$illTool" :dark="true" :decorative="true" class="page-head__photo" />@endif
    </header>

    <nav class="toc wrap" aria-label="{{ __('Pe această pagină') }}">
        <ol>
            @foreach (['parts', 'applications', 'limits', 'verification', 'intake'] as $k)
                @if (! empty($a[$k]['h']))<li><a href="#{{ $k }}">{{ $a[$k]['h'] }}</a></li>@endif
            @endforeach
        </ol>
    </nav>

    @if ($tech->has_demo)
        <div id="demonstratie" tabindex="-1"></div>
        @include('partials.demo-stamping', ['tech' => $tech, 'intro' => null])
    @endif

    @if (! empty($a['parts']))
    <section class="sec sec--white" id="parts">
        <div class="wrap split">
            <div class="split__text">
                <h2><span class="qnum">1</span> {{ $a['parts']['h'] }}</h2>
                <div class="prose">{{ md($a['parts']['body'] ?? '') }}</div>
            </div>
            @if ($photoParts)<figure class="frame split__media"><x-img :media="$photoParts" sizes="(max-width: 900px) 100vw, 50vw" /></figure>@elseif ($illParts)<x-illus :name="$illParts" class="frame split__media" />@endif
        </div>
    </section>
    @endif

    @if (! empty($a['applications']))
    <section class="sec sec--zinc" id="applications">
        <div class="wrap">
            <h2><span class="qnum">2</span> {{ $a['applications']['h'] }}</h2>
            <div class="prose"><p>{{ $a['applications']['body'] ?? '' }}</p></div>
            @php $sectors = $tech->trData('sectors') ?? []; $sectorClaim = $sectors ? Claims::show('stantare.sectoare-vizate') : null; @endphp
            @if ($sectors && $sectorClaim)
                <h3 class="h-sm">{{ __('Sectoare vizate') }} @if ($sectorClaim['pending'])<span class="badge badge--warn">{{ __('de validat') }}</span>@endif</h3>
                <ul class="tags">@foreach ($sectors as $s)<li>{{ $s }}</li>@endforeach</ul>
            @endif
            @if (! empty($a['applications']['note']))<p class="small muted">{{ $a['applications']['note'] }}</p>@endif
        </div>
    </section>
    @endif

    @if (! empty($a['limits']))
    <section class="sec sec--white" id="limits">
        <div class="wrap">
            <h2><span class="qnum">3</span> {{ $a['limits']['h'] }}</h2>
            <div class="prose"><p>{{ $a['limits']['body'] ?? '' }}</p></div>
            @if ($capRows || $machines->isNotEmpty())
                <table class="cap-table">
                    <caption class="sr-only">{{ $a['limits']['h'] }}</caption>
                    <thead><tr><th scope="col">{{ __('Parametru') }}</th><th scope="col">{{ __('Valoare') }}</th><th scope="col">{{ __('Unitate') }}</th></tr></thead>
                    <tbody>
                        @foreach ($capRows as $r)
                            <tr @class(['is-pending' => $r['c']['pending']])><th scope="row">{{ $r['label'] }} @if ($r['c']['pending'])<span class="badge badge--warn">{{ __('de validat') }}</span>@endif</th><td>{{ $r['c']['claim']->value }}</td><td>{{ $r['c']['claim']->unit }}</td></tr>
                        @endforeach
                        @foreach ($machines as $m)
                            <tr><th scope="row">{{ $m->name }}@if ($m->maker) – {{ $m->maker }} {{ $m->model }}@endif</th><td>{{ $m->capacity }}</td><td>{{ $m->capacity_unit }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="pending"><span class="badge badge--line">{{ __('În validare') }}</span> {{ $a['limits']['pending'] ?? '' }}</p>
            @endif
        </div>
    </section>
    @endif

    @if (! empty($a['verification']))
    <section class="sec sec--dark on-dark" id="verification">
        <div class="wrap">
            <h2><span class="qnum">4</span> {{ $a['verification']['h'] }}</h2>
            <p class="lead">{{ $a['verification']['body'] ?? '' }}</p>
            <ol class="flow">@foreach ($a['verification']['steps'] ?? [] as $s)<li>{{ $s }}</li>@endforeach</ol>
        </div>
    </section>
    @endif

    @if ($galleryIds)
        @include('sections.gallery', ['d' => ['heading' => $gallery[0], 'intro' => $gallery[1], 'images' => $galleryIds], 'tone' => 'sec--zinc'])
    @endif

    @if (! empty($a['intake']))
    <section class="sec sec--white" id="intake">
        <div class="wrap split">
            <div class="split__text">
                <h2><span class="qnum">5</span> {{ $a['intake']['h'] }}</h2>
                <div class="prose"><p>{{ $a['intake']['body'] ?? '' }}</p><p>{{ $a['intake']['files'] ?? '' }}</p></div>
                <div class="btn-row">
                    <a class="btn" href="{{ $q('desen') }}" data-track="cta_click" data-track-label="tehnologie_desen_jos">{{ __('Am un desen') }}</a>
                    <a class="btn btn--line" href="{{ $q('proiectare') }}" data-track="cta_click" data-track-label="tehnologie_proiectare">{{ __('Am nevoie de proiectare') }}</a>
                </div>
            </div>
            <div class="checklist">
                <h3 class="h-sm">{{ __('Ce ne ajută să răspundem repede') }}</h3>
                <ul>@foreach ($a['intake']['checklist'] ?? [] as $c)<li>{{ $c }}</li>@endforeach</ul>
                @if ($photoCoil)<figure class="frame"><x-img :media="$photoCoil" sizes="(max-width: 900px) 100vw, 40vw" /></figure>@elseif ($illCoil)<x-illus :name="$illCoil" class="frame" />@endif
            </div>
        </div>
    </section>
    @endif

@endsection
@push('end')
    @vite('resources/js/demo.js')
@endpush

{{-- Lanțul industrial al Argento Group. Rolurile vin din „Companiile grupului”; FEPO acoperă primele două etape. --}}
@php
    $co = \App\Models\Company::where('is_published', true)->get()->keyBy('key');
    $steps = [
        ['fepo', __('Inginerie și proiectare'), __('Analiza piesei, soluția tehnologică, proiectarea 3D.')],
        ['fepo', __('Ștanțe și matrițe'), __('Fabricarea, asamblarea și testarea sculei.')],
        ['grup-simex', __('Producția de componente metalice'), __('Ștanțare progresivă și prelucrări mecanice, în serie.')],
        ['elgarom', __('Tratamente de suprafață'), __('Zincare electrolitică pentru protecție anticorozivă.')],
        [null, __('Produs industrial finit'), __('Piesa ajunge la client, gata de montaj.')],
    ];
    $argento = media_named('logo-argento-alb.png');
@endphp
<section class="sec sec--dark on-dark chain" data-chain>
    <div class="wrap">
        <div class="chain__head">
            <div>@include('sections._head')</div>
            <p class="chain__member">
                @if ($argento)<img src="{{ $argento->url() }}" alt="Argento Group" width="{{ $argento->width }}" height="{{ $argento->height }}" loading="lazy">@endif
                <span lang="en">Member of Argento Group</span>
            </p>
        </div>
        <ol class="chain__line">
            @foreach ($steps as $i => [$key, $title, $text])
                @php $c = $key ? ($co[$key] ?? null) : null; @endphp
                <li @class(['chain__step', 'is-fepo' => $key === 'fepo', 'is-end' => ! $key]) style="--i: {{ $i }}">
                    <span class="chain__node" aria-hidden="true"></span>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                    @if ($c)
                        <p class="chain__co">@if ($key !== 'fepo' && $c->website)<a href="{{ $c->website }}" rel="noopener" target="_blank" data-track="partner_link_clicked" data-track-label="{{ $key }}">{{ $c->name }}</a>@else<strong>{{ $c->name }}</strong>@endif</p>
                    @endif
                </li>
            @endforeach
        </ol>
        @if (\Illuminate\Support\Facades\Route::has('page') && ! request()->is('argento-group'))<p class="chain__more"><a class="btn btn--line" href="{{ page_url('argento-group') }}">{{ __('FEPO în Argento Group') }}</a></p>@endif
    </div>
</section>

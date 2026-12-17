@if (setting('lab.enabled', true) && \Illuminate\Support\Facades\Route::has('lab'))
@php $poster = is_file(public_path('img/lab/die-poster.webp')) ? asset('img/lab/die-poster.webp') : null; @endphp
<section class="sec sec--dark on-dark labt">
    <div class="wrap labt__in">
        <div class="labt__text">
            <h2>{{ $d['heading'] ?? 'FEPO Engineering Lab' }}</h2>
            @if (! empty($d['text']))<p class="lead">{{ $d['text'] }}</p>@endif
            <ul class="labt__modes" aria-label="{{ __('Moduri de vizualizare') }}">
                <li>{{ __('Vedere explodată') }}</li><li>{{ __('Wireframe') }}</li><li>{{ __('Secțiune') }}</li><li>{{ __('Ciclu de ștanțare') }}</li><li>{{ __('Mod educativ') }}</li>
            </ul>
            <p><a class="btn" href="{{ lroute('lab') }}" data-track="cta_click" data-track-label="lab_teaser" data-magnetic>{{ $d['button_label'] ?? __('Deschide Engineering Lab') }}</a></p>
            @if (! empty($d['note']))<p class="small muted">{{ $d['note'] }}</p>@endif
        </div>
        @if ($poster)<figure class="labt__fig"><img src="{{ $poster }}" alt="{{ __('Model 3D ilustrativ al unei ștanțe progresive') }}" loading="lazy" width="1200" height="900"></figure>@endif
    </div>
</section>
@endif

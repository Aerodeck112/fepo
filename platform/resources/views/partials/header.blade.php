@php
    $loc = app()->getLocale();
    $items = \App\Models\MenuItem::where('menu', 'header')->where('locale', $loc)->where('is_visible', true)->orderBy('sort')->get();
    $services = \App\Models\MenuItem::where('menu', 'services')->where('locale', $loc)->where('is_visible', true)->orderBy('sort')->get();
    $current = '/'.ltrim(request()->path(), '/');
    $isOn = fn ($url) => $current === $url || ($url !== '/' && str_starts_with($current, rtrim($url, '/').'/'));
    $servicesUrl = \App\Support\Locales::prefix($loc).'/servicii';
@endphp
<header class="header" data-header>
    <div class="wrap header__in">
        <a class="header__logo" href="{{ lurl('/') }}" aria-label="{{ __(':name – pagina principală', ['name' => setting('company.name', 'FEPO')]) }}">
            @if ($logo)
                <img src="{{ $logo->url() }}" alt="{{ setting('company.name', 'FEPO') }} {{ setting('company.descriptor') }}" width="{{ $logo->width }}" height="{{ $logo->height }}">
            @else
                <span class="wordmark">FEPO</span>
            @endif
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-principal" data-nav-toggle>
            <span class="sr-only">{{ __('Meniu') }}</span>
            <svg viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 8h20M4 14h20M4 20h13"/></svg>
        </button>
        <nav class="nav" id="nav-principal" aria-label="{{ __('Navigare principală') }}" data-nav>
            <ul>
                @foreach ($items as $item)
                    @php $sub = $item->url === $servicesUrl && $services->isNotEmpty(); $active = $isOn($item->url) || ($sub && $services->contains(fn ($s) => $isOn($s->url))); @endphp
                    <li @class(['has-sub' => $sub])>
                        <a href="{{ safe_url($item->url) }}"
                           @class(['btn btn--sm' => $item->is_button])
                           @if ($active) aria-current="page" @endif
                           @if ($item->is_button) data-track="cta_click" data-track-label="header_oferta" @endif>{{ $item->label }}</a>
                        @if ($sub)
                            <ul class="nav__sub" aria-label="{{ $item->label }}">
                                @foreach ($services as $s)<li><a href="{{ safe_url($s->url) }}" @if ($isOn($s->url)) aria-current="page" @endif>{{ $s->label }}</a></li>@endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
            @php $enabled = \App\Support\Locales::enabled(); @endphp
            @if (count($enabled) > 1)
                <ul class="lang" aria-label="{{ __('Limba site-ului') }}">
                    @foreach ($enabled as $code)
                        @php $href = ($alternates ?? [])[$code] ?? lurl('/', $code); @endphp
                        <li><a href="{{ $href }}" hreflang="{{ $code }}" lang="{{ $code }}" @if ($code === $loc) aria-current="true" @endif title="{{ config('fepo.locales.'.$code.'.name') }}"><span class="sr-only">{{ config('fepo.locales.'.$code.'.name') }}</span><span aria-hidden="true">{{ strtoupper($code) }}</span></a></li>
                    @endforeach
                </ul>
            @endif
        </nav>
    </div>
</header>

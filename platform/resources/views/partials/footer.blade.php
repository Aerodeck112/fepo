@php
    $footer = \App\Models\MenuItem::where('menu', 'footer')->where('locale', app()->getLocale())->where('is_visible', true)->orderBy('sort')->get();
    $main = \App\Models\MenuItem::where('menu', 'header')->where('locale', app()->getLocale())->where('is_visible', true)->where('is_button', false)->orderBy('sort')->get();
    $techs = \App\Models\Technology::where('is_published', true)->orderBy('sort')->get()->filter(fn ($t) => $t->availableIn(app()->getLocale(), ['slug', 'title']));
    $phones = setting('company.phones', []);
    $emails = setting('company.emails', []);
@endphp
<footer class="footer on-dark">
    <div class="wrap">
        <div class="footer__grid">
            <div>
                <a class="footer__logo" href="{{ lurl('/') }}">
                    @if ($logo)<img src="{{ $logo->url() }}" alt="{{ setting('company.name', 'ARGENTO GROUP') }}" width="{{ $logo->width }}" height="{{ $logo->height }}" loading="lazy">@endif
                </a>
                <p style="max-width:40ch">{{ lsetting('footer.text') }}</p>
                @if (setting('group.url'))
                    <p><a href="{{ safe_url(setting('group.url')) }}" rel="noopener" target="_blank">{{ setting('group.name', 'Argento Group') }}</a></p>
                @endif
            </div>
            <div>
                <h2>{{ __('Tehnologii') }}</h2>
                <ul>
                    @foreach ($techs as $t)<li><a href="{{ $t->url() }}">{{ $t->tr('nav') ?: $t->tr('title') }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h2>{{ __('Informații') }}</h2>
                {{-- meniul principal (fără tehnologiile listate alături), apoi paginile secundare și politicile --}}
                <ul>
                    @foreach ($main as $i)@if (! $techs->contains(fn ($t) => $t->url() === url($i->url) || $t->url() === $i->url))<li><a href="{{ safe_url($i->url) }}">{{ $i->label }}</a></li>@endif @endforeach
                    @foreach ($footer as $i)@if (! $main->contains('url', $i->url))<li><a href="{{ safe_url($i->url) }}">{{ $i->label }}</a></li>@endif @endforeach
                </ul>
            </div>
            <div>
                <h2>{{ __('Contact') }}</h2>
                <ul>
                    @foreach ($phones as $p)
                        <li>{{ __($p['label']) }}: <a href="{{ tel_href($p['number']) }}" data-track="contact_click" data-track-label="telefon">{{ $p['number'] }}</a></li>
                    @endforeach
                    @foreach ($emails as $e)
                        <li><a href="mailto:{{ $e['email'] }}" data-track="contact_click" data-track-label="email">{{ $e['email'] }}</a></li>
                    @endforeach
                    <li>{{ company_address() }}</li>
                    @foreach (['facebook' => 'Facebook', 'linkedin' => 'LinkedIn'] as $net => $label)
                        @if (setting('social.'.$net))<li><a href="{{ safe_url(setting('social.'.$net)) }}" rel="noopener me" target="_blank" data-track="contact_click" data-track-label="{{ $net }}">{{ $label }}</a></li>@endif
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="footer__base">
            <span>© {{ date('Y') }} {{ setting('company.legal_name') ?: setting('company.name', 'ARGENTO GROUP') }}@if (setting('company.cui')), CUI {{ setting('company.cui') }}@endif</span>
            @if (\App\Support\TagConfig::needsConsent())<button type="button" data-consent-open>{{ __('Preferințe cookies') }}</button>@endif
            <a href="https://anpc.ro/ce-este-sal/" rel="noopener" target="_blank" title="{{ __('Soluționarea alternativă a litigiilor') }}">ANPC – SAL</a>
            <span class="footer__credit" lang="en">POWERED BY VITIM</span>
        </div>
    </div>
</footer>

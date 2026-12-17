@php
    $loc = app()->getLocale();
    $menu = fn ($m) => \App\Models\MenuItem::where('menu', $m)->where('locale', $loc)->where('is_visible', true)->orderBy('sort')->get();
    $phones = setting('company.phones', []);
    $emails = setting('company.emails', []);
    $argento = media_named('logo-argento-alb.png');
    $partners = \App\Models\Company::where('is_published', true)->where('key', '!=', 'fepo')->orderBy('sort')->get();
@endphp
<footer class="footer on-dark">
    <div class="wrap">
        <div class="footer__grid">
            <div class="footer__brand">
                <a class="footer__logo" href="{{ lurl('/') }}">
                    @if ($logo)<img src="{{ $logo->url() }}" alt="{{ setting('company.name', 'FEPO') }}" width="{{ $logo->width }}" height="{{ $logo->height }}" loading="lazy">@endif
                </a>
                <p>{{ lsetting('footer.text') }}</p>
                @if (setting('group.url'))
                    <a class="footer__group" href="{{ safe_url(setting('group.url')) }}" rel="noopener" target="_blank" data-track="partner_link_clicked" data-track-label="argento-group">
                        @if ($argento)<img src="{{ $argento->url() }}" alt="Argento Group" width="{{ $argento->width }}" height="{{ $argento->height }}" loading="lazy">@endif
                        <span lang="en">Member of Argento Group</span>
                    </a>
                @endif
            </div>
            <div>
                <h2>{{ __('Servicii') }}</h2>
                <ul>@foreach ($menu('services') as $i)<li><a href="{{ safe_url($i->url) }}">{{ $i->label }}</a></li>@endforeach</ul>
            </div>
            <div>
                <h2>{{ __('FEPO') }}</h2>
                <ul>
                    @foreach ($menu('header')->where('is_button', false) as $i)<li><a href="{{ safe_url($i->url) }}">{{ $i->label }}</a></li>@endforeach
                    @foreach ($menu('footer') as $i)<li><a href="{{ safe_url($i->url) }}">{{ $i->label }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h2>{{ __('Contact') }}</h2>
                <ul>
                    @foreach ($phones as $p)<li><a href="{{ tel_href($p['number']) }}" data-track="phone_clicked">{{ $p['number'] }}</a></li>@endforeach
                    @foreach ($emails as $e)<li><a href="mailto:{{ $e['email'] }}" data-track="email_clicked">{{ $e['email'] }}</a></li>@endforeach
                    <li>{{ company_address() }}</li>
                </ul>
                @if ($partners->isNotEmpty())
                    <h2>{{ __('Companii partenere') }}</h2>
                    <ul>@foreach ($partners as $c)@if ($c->website)<li><a href="{{ $c->website }}" rel="noopener" target="_blank" data-track="partner_link_clicked" data-track-label="{{ $c->key }}">{{ $c->name }}</a></li>@endif @endforeach</ul>
                @endif
            </div>
        </div>
        <div class="footer__base">
            <span>© {{ date('Y') }} {{ setting('company.legal_name') ?: setting('company.name', 'FEPO') }}@if (setting('company.cui')), CUI {{ setting('company.cui') }}@endif</span>
            @if (\App\Support\TagConfig::needsConsent())<button type="button" data-consent-open>{{ __('Preferințe cookies') }}</button>@endif
            <a href="https://anpc.ro/ce-este-sal/" rel="noopener" target="_blank">ANPC – SAL</a>
            <a href="https://ec.europa.eu/consumers/odr" rel="noopener" target="_blank">SOL</a>
            <span class="footer__credit">Developed by VITIM SRL</span>
        </div>
    </div>
</footer>

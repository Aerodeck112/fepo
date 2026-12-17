{{-- Indicatorul paginii, după modelul indicatorului de pe desenele tehnice FEPO: ce pagină e, cine a întocmit-o, când a fost revizuită. --}}
<aside class="tblock" aria-label="{{ __('Despre această pagină') }}">
    <div class="wrap">
        <dl>
            <div class="tblock__name"><dt>{{ __('Denumire') }}</dt><dd>{{ $title }}</dd></div>
            <div><dt>{{ __('Întocmit') }}</dt><dd>FEPO Steel Engineering</dd></div>
            <div><dt>{{ __('Revizuit') }}</dt><dd>{{ optional($updated ?? null)->format('d.m.Y') ?? '–' }}</dd></div>
            <div><dt>{{ __('Limba') }}</dt><dd>{{ strtoupper(app()->getLocale()) }}</dd></div>
            <div><dt>{{ __('Grup') }}</dt><dd>Argento Group</dd></div>
        </dl>
    </div>
</aside>

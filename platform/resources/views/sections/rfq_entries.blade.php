@php $quote = page_url('solicita-oferta'); @endphp
<section class="sec sec--white">
    <div class="wrap">
        @include('sections._head', ['d' => $d])
        <div class="entry-cards">
            @foreach (['drawing' => 'desen', 'design' => 'proiectare'] as $k => $entry)
                @if (! empty($d[$k]['t']))
                    <a class="entry-card" href="{{ $quote }}?intrare={{ $entry }}#formular" data-track="cta_click" data-track-label="intrare_{{ $entry }}">
                        <span class="entry-card__icon" aria-hidden="true">
                            @if ($entry === 'desen')
                                <svg viewBox="0 0 48 48"><rect x="6" y="10" width="36" height="28"/><path d="M12 30h24M12 30v-12h14v12M30 18h6"/><circle cx="19" cy="24" r="2.5"/></svg>
                            @else
                                <svg viewBox="0 0 48 48"><path d="M10 38l6-2 20-20-4-4-20 20-2 6zM28 12l4 4"/><path d="M8 44h32"/></svg>
                            @endif
                        </span>
                        <span class="entry-card__t">{{ $d[$k]['t'] }}</span>
                        <span class="entry-card__d">{{ $d[$k]['text'] ?? '' }}</span>
                        <span class="entry-card__b">{{ $d[$k]['button'] ?? '' }} →</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>

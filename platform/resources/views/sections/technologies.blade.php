@php
    $loc = app()->getLocale();
    $all = \App\Models\Technology::orderBy('sort')->get();
    $published = $all->filter(fn ($t) => $t->is_published && $t->availableIn($loc, ['slug', 'title', 'lead']));
    $quote = page_url('solicita-oferta');
@endphp
<section class="sec sec--white">
    <div class="wrap">
        @include('sections._head', ['d' => $d])
        <ul class="tech-list">
            @foreach ($published as $t)
                <li class="tech is-live">
                    <a href="{{ $t->url() }}"><span class="tech__t">{{ $t->tr('title') }}</span><span class="tech__d">{{ $t->tr('lead') }}</span><span class="tech__go" aria-hidden="true">→</span></a>
                </li>
            @endforeach
            @foreach ($all->diff($published) as $t)
                <li class="tech">
                    <a href="{{ $quote }}?proces={{ $t->process }}#formular"><span class="tech__t">{{ __(\App\Models\QuoteRequest::PROCESSES[$t->process] ?? $t->key) }}</span><span class="tech__d">{{ __('Trimiteți cererea; pagina tehnologică este în pregătire.') }}</span><span class="tech__go" aria-hidden="true">→</span></a>
                </li>
            @endforeach
        </ul>
        @if (! empty($d['note']))<p class="small muted">{{ $d['note'] }}</p>@endif
    </div>
</section>

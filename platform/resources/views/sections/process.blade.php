{{-- Procesul pe etape: lista din stânga rămâne pe loc, fotografia și explicația etapei active se schimbă la derulare. --}}
@php $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['title']))); @endphp
@if ($items)
<section class="sec sec--dark on-dark process" data-process>
    <div class="wrap">
        @include('sections._head')
        <div class="process__grid">
            <ol class="process__list">
                @foreach ($items as $i => $it)
                    <li @class(['process__step', 'is-on' => $i === 0]) data-step="{{ $i }}">
                        <h3><span class="process__n">{{ $i + 1 }}</span>{{ $it['title'] }}</h3>
                        <div class="process__body">
                            @if (! empty($it['text']))<p>{{ $it['text'] }}</p>@endif
                            @if (! empty($it['image']) && media_item($it['image']))<figure class="process__photo-inline"><x-img :media="$it['image']" sizes="(max-width: 900px) 100vw, 50vw" /></figure>@endif
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="process__stage" aria-hidden="true">
                @foreach ($items as $i => $it)
                    @if (! empty($it['image']) && media_item($it['image']))
                        <figure @class(['is-on' => $i === 0]) data-step-photo="{{ $i }}"><x-img :media="$it['image']" sizes="50vw" alt="" /></figure>
                    @endif
                @endforeach
                <p class="process__count"><span data-process-count>1</span> / {{ count($items) }}</p>
            </div>
        </div>
        @if (! empty($d['button_label']) && ! empty($d['button_url']))<p class="process__more"><a class="btn btn--line" href="{{ link_url($d['button_url']) }}">{{ $d['button_label'] }}</a></p>@endif
    </div>
</section>
@endif

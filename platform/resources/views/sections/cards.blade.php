{{-- Carduri cu legătură (produse, ghiduri, sectoare). Cu „claim”, secțiunea apare doar dacă afirmația din registru e publicabilă. --}}
@php
    $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['title'])));
    $gate = ! empty($d['claim']) ? \App\Support\Claims::show($d['claim']) : ['pending' => false];
@endphp
@if ($items && $gate)
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        @if ($gate['pending'])<p><span class="badge badge--warn">{{ __('de validat') }}</span></p>@endif
        <ul class="cards">
            @foreach ($items as $item)
                @php
                    $href = ! empty($item['url']) ? link_url($item['url'], '') : '';
                    $ill = ! empty($item['illus']) && view()->exists('illus.'.$item['illus']) ? $item['illus'] : null;
                @endphp
                <li @class(['lcard', 'lcard--link' => $href])>
                    @if ($href)<a class="lcard__link" href="{{ $href }}">@endif
                        @if (! empty($item['image']) && media_item($item['image']))
                            <span class="lcard__media"><x-img :media="$item['image']" sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw" /></span>
                        @elseif ($ill)
                            <span @class(['lcard__media', 'lcard__media--icon' => str_starts_with($ill, 'icon-')])><x-illus :name="$ill" :decorative="true" /></span>
                        @endif
                        <span class="lcard__body">
                            <span class="lcard__title">{{ $item['title'] }}</span>
                            @if (! empty($item['text']))<span class="lcard__text">{{ $item['text'] }}</span>@endif
                            @if ($href && ! empty($item['label']))<span class="lcard__go">{{ $item['label'] }} <span aria-hidden="true">→</span></span>@endif
                        </span>
                    @if ($href)</a>@endif
                </li>
            @endforeach
        </ul>
        @if (! empty($d['note']))<div class="cards__note prose">{{ md($d['note']) }}</div>@endif
    </div>
</section>
@endif

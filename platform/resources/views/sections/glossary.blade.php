{{-- Glosar: termen și definiție, în limba paginii. --}}
@php $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['term']))); @endphp
@if ($items)
<section class="sec {{ $tone ?? 'sec--white' }}" id="glosar">
    <div class="wrap">
        @include('sections._head')
        <dl class="glossary">
            @foreach ($items as $item)
                <div><dt>{{ $item['term'] }}</dt><dd>{{ $item['text'] ?? '' }}</dd></div>
            @endforeach
        </dl>
    </div>
</section>
@endif

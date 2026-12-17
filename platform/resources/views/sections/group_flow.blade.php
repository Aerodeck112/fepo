{{-- Traseul piesei prin companiile grupului. O piesă stilizată parcurge linia, doar cât secțiunea e vizibilă și fără mișcare redusă. --}}
@php
    $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['title'])));
    $companies = \App\Models\Company::whereIn('key', array_column($items, 'company'))->where('is_published', true)->get()->keyBy('key');
    $icons = ['grup-simex' => 'icon-press', 'fepo' => 'icon-die', 'elgarom' => 'icon-bath'];
@endphp
@if ($items)
<section class="sec sec--dark on-dark">
    <div class="wrap">
        @include('sections._head')
        <div class="flowline-wrap" data-anim style="--n: {{ count($items) + (empty($d['note']) ? 0 : 1) }}">
            <span class="flowline__part" aria-hidden="true"></span>
            <ol class="flowline" style="--n: {{ count($items) + (empty($d['note']) ? 0 : 1) }}">
                @foreach ($items as $i => $item)
                    @php $c = $companies[$item['company'] ?? ''] ?? null; @endphp
                    <li style="--i: {{ $i }}">
                        <span class="flowline__node">@if (isset($icons[$item['company'] ?? '']))<x-illus :name="$icons[$item['company']]" :dark="true" :decorative="true" />@endif</span>
                        @if ($c)<a class="flowline__co" href="{{ page_url($c->key) }}">{{ $c->name }}</a>@endif
                        <h3>{{ $item['title'] }}</h3>
                        @if (! empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                    </li>
                @endforeach
                @if (! empty($d['note']))
                    <li class="flowline__end" style="--i: {{ count($items) }}">
                        <span class="flowline__node flowline__node--end" aria-hidden="true"><svg viewBox="0 0 64 64"><path d="M14 34l12 12 24-28" fill="none" stroke="currentColor" stroke-width="4"/></svg></span>
                        <h3>{{ $d['note'] }}</h3>
                    </li>
                @endif
            </ol>
        </div>
    </div>
</section>
@endif

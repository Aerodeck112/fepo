{{-- De la idee la piesă: etapele desenate ca o bandă de tablă cu posturi de lucru, parcursă la derulare. --}}
@php $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['title']))); $n = count($items); @endphp
<section class="sec story" id="inginerie" data-story>
    <div class="wrap">
        <div class="story__head">
            <h2>{{ $d['heading'] ?? '' }}</h2>
            @if (! empty($d['intro']))<p class="lead">{{ $d['intro'] }}</p>@endif
        </div>
        @if ($n)
        <div class="story__strip" style="--n: {{ $n }}">
            <svg class="story__band" viewBox="0 0 {{ $n * 100 }} 60" preserveAspectRatio="none" aria-hidden="true">
                <rect class="band" x="0" y="12" width="{{ $n * 100 }}" height="36"/>
                @for ($i = 0; $i < $n; $i++)
                    <g class="st" style="--i: {{ $i }}">
                        <circle cx="{{ $i * 100 + 14 }}" cy="20" r="3"/>
                        @if ($i >= 1)<circle cx="{{ $i * 100 + 50 }}" cy="30" r="{{ min(4 + $i, 9) }}"/>@endif
                        @if ($i >= 4)<path d="M{{ $i * 100 + 30 }} 18h40v24h-40z" class="cut"/>@endif
                        @if ($i === $n - 1)<path d="M{{ $i * 100 + 30 }} 18h40v24h-40z" class="out"/>@endif
                    </g>
                @endfor
                <rect class="story__fill" x="0" y="12" width="{{ $n * 100 }}" height="36"/>
            </svg>
            <ol class="story__steps">
                @foreach ($items as $i => $it)<li style="--i: {{ $i }}"><span>{{ $it['title'] }}</span></li>@endforeach
            </ol>
        </div>
        @endif
    </div>
</section>

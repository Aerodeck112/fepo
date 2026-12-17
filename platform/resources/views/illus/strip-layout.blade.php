<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- banda cu găurile de pilotare; pasul p --}}
    <rect class="il-part" x="10" y="120" width="460" height="124"/>
    @for ($k = 0; $k < 7; $k++)<circle class="il-ink" cx="{{ 45 + $k * 70 }}" cy="136" r="6"/>@endfor
    <path class="il-fine" d="M45 110V96M115 110V96M45 102H115M45 102l7 -4v8zM115 102l-7 -4v8z"/>
    <text class="il-txt" x="80" y="92" text-anchor="middle">p</text>
    {{-- direcția de avans (mișcare) --}}
    <g class="il-feed"><path class="il-move" d="M300 98H372M372 98l-9 -5M372 98l-9 5"/></g>
    {{-- stațiile: perforare, decupare, contur, îndoire, separare --}}
    <g class="il-draw" style="--i:1"><circle class="il-ink" cx="150" cy="176" r="7"/><circle class="il-ink" cx="150" cy="216" r="7"/></g>
    <g class="il-draw" style="--i:2"><circle class="il-ink" cx="220" cy="176" r="7"/><circle class="il-ink" cx="220" cy="216" r="7"/><path class="il-ink" d="M196 154H244V160H196Z"/></g>
    <g class="il-draw" style="--i:3"><circle class="il-ink" cx="290" cy="176" r="7"/><circle class="il-ink" cx="290" cy="216" r="7"/><path class="il-ink" d="M266 160V234H314V160"/></g>
    <g class="il-draw" style="--i:4"><path class="il-solid" d="M336 160H384V234H336Z"/><circle class="il-ink" cx="360" cy="176" r="7"/><circle class="il-ink" cx="360" cy="216" r="7"/><path class="il-center" d="M336 198H384"/></g>
    <g class="il-draw il-out" style="--i:5"><path class="il-solid" d="M410 170H458V262H410Z"/><path class="il-move" d="M410 170H458V262H410Z"/><circle class="il-ink" cx="434" cy="190" r="7"/><circle class="il-ink" cx="434" cy="230" r="7"/></g>
    @foreach ([45, 150, 220, 290, 360, 434] as $i => $x)<text class="il-txt" x="{{ $x }}" y="284" text-anchor="middle">{{ $i + 1 }}</text>@endforeach
    <path class="il-fine" d="M10 268H470"/>
</svg>

<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- vedere laterală: capetele de ghidare, firul și placa --}}
    <rect class="il-solid" x="80" y="24" width="80" height="52"/>
    <path class="il-solid" d="M104 76H136L128 98H112Z"/>
    <rect class="il-solid" x="80" y="286" width="80" height="52"/>
    <path class="il-solid" d="M112 262H128L136 286H104Z"/>
    <path class="il-wire" d="M120 98V262"/>
    <rect class="il-part" x="28" y="158" width="89" height="44"/>
    <rect class="il-part" x="123" y="158" width="89" height="44"/>
    <g class="il-sparks">
        <path class="il-spark" style="--c:0" d="M120 166l-5 -3m5 3l5 -3m-5 3l0 -6"/>
        <path class="il-spark" style="--c:1" d="M120 182l-6 1m6 -1l6 1m-6 -1l-3 -5"/>
        <path class="il-spark" style="--c:2" d="M120 196l-5 3m5 -3l5 3m-5 -3l2 -6"/>
    </g>
    <path class="il-fine" d="M24 220H216"/>
    {{-- vedere de sus: conturul tăiat --}}
    <rect class="il-part" x="252" y="60" width="204" height="236"/>
    <path class="il-fine" d="M252 50V40M456 50V40M252 45H456"/>
    <path class="il-ink il-contour" d="M300 112H404V166H362V248H300Z"/>
    <path class="il-move il-cut" d="M300 112H404V166H362V248H300Z"/>
    <circle class="il-move-fill il-wire-dot" r="5" cx="0" cy="0"/>
    <circle class="il-fine" cx="300" cy="112" r="8"/>
    <g class="il-axes"><path d="M262 336H302M302 336l-7 -4v8zM262 336V316M262 316l-4 7h8z"/><text x="308" y="340">X</text><text x="256" y="310">Y</text></g>
</svg>

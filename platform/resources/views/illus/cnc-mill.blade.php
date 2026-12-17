<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    <clipPath id="{{ $uid }}-tool"><rect x="232" y="122" width="16" height="104"/></clipPath>
    {{-- vedere de sus: traiectoria frezei în buzunar --}}
    <rect class="il-fine" x="24" y="24" width="150" height="112"/>
    <rect class="il-ink" x="44" y="46" width="110" height="70"/>
    <path class="il-move il-toolpath" d="M54 56H144V66H54V76H144V86H54V96H144V106H54"/>
    <text class="il-txt" x="30" y="152">XY</text>
    {{-- masa, menghina, piesa cu buzunar --}}
    <rect class="il-solid" x="40" y="280" width="400" height="24"/>
    <path class="il-fine" d="M60 292H420"/>
    <rect class="il-solid" x="120" y="246" width="240" height="34"/>
    <rect class="il-solid" x="120" y="204" width="22" height="42"/><rect class="il-solid" x="338" y="204" width="22" height="42"/>
    <path class="il-part" d="M142 206H190V226H290V206H338V246H142Z"/>
    <path class="il-fine" d="M190 226V252M290 226V252M190 248H290"/>
    {{-- capul de frezare (mișcare pe X) --}}
    <g class="il-mill-head">
        <rect class="il-solid" x="212" y="20" width="56" height="78"/>
        <path class="il-solid" d="M222 98H258L252 122H228Z"/>
        <rect class="il-move-fill" x="232" y="122" width="16" height="104"/>
        <g clip-path="url(#{{ $uid }}-tool)"><g class="il-flutes">@for ($i = 0; $i < 14; $i++)<path d="M226 {{ 112 + $i * 10 }}l28 -14"/>@endfor</g></g>
        <path class="il-center" d="M240 10V236"/>
        <circle class="il-chip" style="--c:0" cx="252" cy="222" r="2.5"/><circle class="il-chip" style="--c:1" cx="228" cy="220" r="2"/><circle class="il-chip" style="--c:2" cx="256" cy="216" r="2"/>
    </g>
    <g class="il-axes"><path d="M410 336H450M450 336l-7 -4v8zM410 336V316M410 316l-4 7h8z"/><text x="456" y="340">X</text><text x="404" y="310">Z</text></g>
</svg>

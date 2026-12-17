<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- coloana și electrodul (mișcare pe Z) --}}
    <rect class="il-solid" x="196" y="0" width="88" height="56"/>
    <g class="il-ram">
        <rect class="il-solid" x="224" y="56" width="32" height="74"/>
        <rect class="il-solid" x="208" y="130" width="64" height="14"/>
        <path class="il-move-fill" d="M220 144H260V176H252V196H228V176H220Z"/>
        <path class="il-ink" d="M220 144H260V176H252V196H228V176H220Z"/>
    </g>
    {{-- cuva cu dielectric, piesa cu cavitatea --}}
    <path class="il-ink" d="M60 170V330H420V170"/>
    <rect class="il-liquid" x="62" y="200" width="356" height="128"/>
    <path class="il-wave" d="M62 200q22 -6 44 0t44 0t44 0t44 0t44 0t44 0t44 0t44 0t44 0"/>
    <path class="il-part" d="M150 252H228V266H252V252H330V328H150Z"/>
    <g class="il-sparks">
        <path class="il-spark" style="--c:0" d="M234 264l-4 -5m4 5l4 -5"/>
        <path class="il-spark" style="--c:1" d="M246 264l-4 -5m4 5l4 -5"/>
        <path class="il-spark" style="--c:2" d="M240 262l0 -7"/>
    </g>
    @foreach ([[110, 300, 0], [360, 290, 1], [390, 310, 2], [130, 280, 3]] as [$bx, $by, $c])<circle class="il-bubble" style="--c:{{ $c }}" cx="{{ $bx }}" cy="{{ $by }}" r="3"/>@endforeach
    <path class="il-center" d="M240 40V340"/>
    <g class="il-axes"><path d="M440 60V100M440 100l-4 -7h8z"/><text x="448" y="86">Z</text></g>
</svg>

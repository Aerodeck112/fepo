<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- baia: ionii de zinc migrează spre piesă --}}
    <rect class="il-liquid" x="24" y="24" width="432" height="150"/>
    <path class="il-wave" d="M24 40q18 -8 36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0t36 0"/>
    <g class="il-ions">
        @foreach ([[70, 70], [130, 110], [190, 60], [250, 120], [310, 80], [370, 120], [420, 66]] as $k => [$x, $y])
            <circle class="il-ion" style="--c:{{ $k }}" cx="{{ $x }}" cy="{{ $y }}" r="5"/>
        @endforeach
    </g>
    {{-- secțiune prin piesă: oțel, strat de zinc, pasivare, etanșare --}}
    <rect class="il-solid" x="24" y="226" width="432" height="110"/>
    <path class="il-fine" d="M40 250l24 24M80 250l24 24M120 250l24 24M160 250l24 24M200 250l24 24M240 250l24 24M280 250l24 24M320 250l24 24M360 250l24 24M400 250l24 24"/>
    <rect class="il-part il-grow" style="--i:0" x="24" y="200" width="432" height="26"/>
    <rect class="il-ink il-grow" style="--i:1" x="24" y="190" width="432" height="10"/>
    <path class="il-ink il-grow" style="--i:2" d="M24 182H456" stroke-dasharray="3 5"/>
    {{-- marcaje 1-2-3 și grosimea stratului --}}
    <g class="il-dims">
        <g class="il-dim" style="--i:0"><path d="M470 200V226M462 200H478M462 226H478"/></g>
        <g class="il-dim" style="--i:1"><path d="M300 213L340 150"/><circle cx="346" cy="140" r="11" style="fill:none"/><text x="346" y="145" text-anchor="middle">1</text></g>
        <g class="il-dim" style="--i:2"><path d="M220 195L250 150"/><circle cx="256" cy="140" r="11" style="fill:none"/><text x="256" y="145" text-anchor="middle">2</text></g>
        <g class="il-dim" style="--i:3"><path d="M140 182L160 150"/><circle cx="166" cy="140" r="11" style="fill:none"/><text x="166" y="145" text-anchor="middle">3</text></g>
    </g>
    <circle class="il-select" cx="470" cy="213" r="18"/>
</svg>

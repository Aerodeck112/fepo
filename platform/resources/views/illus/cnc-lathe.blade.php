<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    <clipPath id="{{ $uid }}-wp"><path d="M146 165H300V172H390V208H300V215H146Z"/></clipPath>
    {{-- batiu, păpușa fixă, mandrina --}}
    <rect class="il-solid" x="24" y="268" width="432" height="22"/>
    <path class="il-fine" d="M24 300H456M40 279H440"/>
    <rect class="il-solid" x="24" y="104" width="92" height="164"/>
    <circle class="il-fine" cx="70" cy="146" r="14"/><path class="il-fine" d="M70 132V146L80 152"/>
    <rect class="il-part" x="116" y="128" width="30" height="124"/>
    <g class="il-chuck"><rect class="il-solid" x="146" y="150" width="16" height="12"/><rect class="il-solid" x="146" y="218" width="16" height="12"/></g>
    {{-- piesa: diametrul mare și treapta strunjită --}}
    <path class="il-part" d="M146 165H300V172H390V208H300V215H146Z"/>
    <g clip-path="url(#{{ $uid }}-wp)"><g class="il-rot">@for ($i = -4; $i < 26; $i++)<path class="il-fine" d="M{{ 146 + $i * 12 }} 160l-14 60"/>@endfor</g></g>
    <path class="il-center" d="M100 190H430"/>
    {{-- păpușa mobilă cu vârf --}}
    <path class="il-solid" d="M404 150H456V268H404Z"/><path class="il-ink" d="M404 182L392 190L404 198"/>
    {{-- cota lungimii strunjite --}}
    <path class="il-fine" d="M300 168V128M390 168V128M300 136H390M300 136l8 -4v8zM390 136l-8 -4v8z"/>
    <text class="il-txt" x="345" y="126" text-anchor="middle">L</text>
    {{-- cuțitul (mișcare) și așchiile --}}
    <g class="il-lathe-tool">
        <rect class="il-solid" x="352" y="236" width="40" height="32"/>
        <path class="il-move-fill" d="M362 236L370 209L380 236Z"/>
        <path class="il-chip" style="--c:0" d="M374 206c4 -10 14 -8 12 0"/>
        <path class="il-chip" style="--c:1" d="M378 204c6 -8 14 -4 10 4"/>
        <path class="il-chip" style="--c:2" d="M372 204c2 -9 10 -10 12 -3"/>
    </g>
    {{-- axe --}}
    <g class="il-axes"><path d="M40 336H80M80 336l-7 -4v8zM40 336V316M40 316l-4 7h8z"/><text x="86" y="340">Z</text><text x="34" y="310">X</text></g>
</svg>

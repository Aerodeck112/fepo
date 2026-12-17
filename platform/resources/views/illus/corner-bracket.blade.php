<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- stâlp și grindă din lemn, cu fibra lemnului --}}
    <rect class="il-part" x="110" y="24" width="96" height="312"/>
    <path class="il-fine" d="M130 34V326M152 34C148 120 156 220 150 326M180 34V326"/>
    <rect class="il-part" x="206" y="204" width="250" height="64"/>
    <path class="il-fine" d="M216 222H446M216 246C300 240 380 252 446 246"/>
    {{-- colțarul: aripa verticală pe stâlp, aripa orizontală pe grindă --}}
    <path class="il-solid" d="M206 96H220V190H330V204H206Z"/>
    <path class="il-fine" d="M220 120L238 102M220 150L238 132M252 190L270 172M290 190L308 172"/>
    {{-- șuruburile intră pe rând în lemn --}}
    <g class="il-screw-x" style="--i:0"><path class="il-ink" d="M228 124H174"/><rect class="il-move-fill" x="220" y="116" width="10" height="16"/></g>
    <g class="il-screw-x" style="--i:1"><path class="il-ink" d="M228 160H174"/><rect class="il-move-fill" x="220" y="152" width="10" height="16"/></g>
    <g class="il-screw-y" style="--i:2"><path class="il-ink" d="M254 182V240"/><rect class="il-move-fill" x="246" y="180" width="16" height="10"/></g>
    <g class="il-screw-y" style="--i:3"><path class="il-ink" d="M296 182V240"/><rect class="il-move-fill" x="288" y="180" width="16" height="10"/></g>
    {{-- cote --}}
    <g class="il-dims">
        <g class="il-dim" style="--i:0"><path d="M352 190H372M352 204H372M366 166V190M366 228V204"/><text x="380" y="202">t</text></g>
        <g class="il-dim" style="--i:1"><path d="M206 80V60M330 80V60M206 66H330"/><text x="268" y="56" text-anchor="middle">b</text></g>
        <g class="il-dim" style="--i:2"><path d="M98 96H78M98 204H78M84 96V204"/><text x="70" y="154" text-anchor="end">a</text></g>
    </g>
    {{-- îndoirea (selecție) --}}
    <circle class="il-select" cx="213" cy="197" r="16"/>
</svg>

<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- axe: cost pe piesă (€) și volum (Q) --}}
    <g class="il-axes"><path d="M70 320V40M60 310H462" style="fill:none"/><path d="M70 32l-6 12h12zM470 310l-12 -6v12z"/><text x="58" y="44" text-anchor="end">€</text><text x="462" y="334" text-anchor="end">Q</text></g>
    {{-- fără ștanță: preț constant pe piesă --}}
    <path class="il-ink" d="M70 230.6H450" stroke-dasharray="10 6"/>
    {{-- ștanțare: prețul pe piesă plus ștanța împărțită la volum --}}
    <path class="il-ink il-curve" d="M104.0 53.6 L108.8 83.2 L113.5 106.4 L118.3 125.0 L123.0 140.3 L127.8 153.1 L132.5 163.9 L137.3 173.2 L142.0 181.3 L146.8 188.3 L151.5 194.6 L156.3 200.1 L161.0 205.1 L165.8 209.6 L175.3 217.4 L184.8 223.8 L194.3 229.3 L203.8 234.0 L213.3 238.1 L222.8 241.7 L232.3 244.8 L241.8 247.6 L251.3 250.1 L260.8 252.4 L270.3 254.4 L279.8 256.3 L289.3 258.0 L298.8 259.6 L308.3 261.0 L317.8 262.3 L327.3 263.6 L336.8 264.7 L346.3 265.8 L355.8 266.7 L365.3 267.7 L374.8 268.5 L384.3 269.4 L393.8 270.1 L403.3 270.9 L412.8 271.5 L422.3 272.2 L431.8 272.8 L441.3 273.4"/>
    {{-- volumul de echilibru --}}
    <path class="il-center" d="M196.7 230.6V310"/>
    <g class="il-dim" style="--i:0"><text x="196.7" y="334" text-anchor="middle">Q*</text></g>
    <circle class="il-select" cx="196.7" cy="230.6" r="12"/>
    {{-- zona în care ștanța e mai ieftină --}}
    <path class="il-move il-gain" d="M214 238H446"/>
</svg>

<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    @include('illus._grid')
    {{-- stânga: tăiere laser – capul parcurge conturul, fără ștanță --}}
    <rect class="il-part" x="24" y="226" width="196" height="84"/>
    <path class="il-fine" d="M54 248H190V292H54Z M100 270m-10 0a10 10 0 1 0 20 0a10 10 0 1 0 -20 0"/>
    <path class="il-move il-toolpath" d="M54 248H190V292H54Z"/>
    <g class="il-mill-head">
        <rect class="il-solid" x="106" y="104" width="32" height="56"/>
        <path class="il-ink" d="M110 160L122 180L134 160"/>
        <path class="il-move" d="M122 182V246"/>
    </g>
    <path class="il-fine" d="M40 90H204"/>
    <path class="il-fine" d="M240 30V330" stroke-dasharray="4 6"/>
    {{-- dreapta: ștanța – berbecul coboară, banda avansează cu un pas --}}
    <path class="il-ink" d="M276 40V250M448 40V250M268 40H456"/>
    <g class="il-press-ram">
        <rect class="il-move-fill" x="290" y="96" width="144" height="40"/>
        <path class="il-ink" d="M318 136V156M362 136V156M406 136V156"/>
    </g>
    <rect class="il-solid" x="290" y="194" width="144" height="40"/>
    <rect class="il-part" x="262" y="178" width="200" height="12"/>
    <path class="il-fine" d="M312 178V190M324 178V190M356 178V190M368 178V190M400 178V190M412 178V190"/>
    <g class="il-feed"><path class="il-move" d="M276 300H332M320 292L332 300L320 308"/></g>
    <g class="il-parts-out">
        <rect class="il-part" x="380" y="268" width="26" height="18"/><rect class="il-part" x="414" y="276" width="26" height="18"/>
    </g>
</svg>

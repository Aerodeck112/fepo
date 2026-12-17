<svg viewBox="0 0 480 360" @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif>
    {{-- foaie de desen: chenar și indicator --}}
    <rect class="il-paper" x="12" y="12" width="456" height="336"/>
    <rect class="il-fine" x="24" y="24" width="432" height="312"/>
    <path class="il-fine" d="M300 284H456M300 284V336M360 284V336M300 302H456M300 320H456"/>
    {{-- vedere frontală --}}
    <rect class="il-ink" x="80" y="80" width="150" height="170"/>
    <circle class="il-ink" cx="120" cy="120" r="12"/><circle class="il-ink" cx="190" cy="120" r="12"/>
    <rect class="il-ink" x="115" y="180" width="80" height="24" rx="12"/>
    <path class="il-center" d="M100 120H210M120 100V140M190 100V140M155 172V212"/>
    {{-- vedere laterală cu flanșa îndoită --}}
    <path class="il-ink" d="M268 80H284V250H268Z M284 250H336V234H284"/>
    {{-- cote (se desenează pe rând) --}}
    <g class="il-dims">
        <g class="il-dim" style="--i:0"><path d="M80 74V54M230 74V54M80 60H230M80 60l8 -4v8zM230 60l-8 -4v8z"/><text x="155" y="52" text-anchor="middle">A</text></g>
        <g class="il-dim" style="--i:1"><path d="M74 80H50M74 250H50M56 80V250M56 80l-4 8h8zM56 250l-4 -8h8z"/><text x="44" y="170" text-anchor="middle">B</text></g>
        <g class="il-dim" style="--i:2"><path d="M198 112L246 70H270"/><text x="274" y="74">Ø D</text></g>
        <g class="il-dim" style="--i:3"><path d="M268 270V258M284 270V258M256 266H296"/><text x="276" y="284" text-anchor="middle">t</text></g>
    </g>
    {{-- caracteristica selectată (galben = selecție) --}}
    <circle class="il-select" cx="120" cy="120" r="20"/>
</svg>

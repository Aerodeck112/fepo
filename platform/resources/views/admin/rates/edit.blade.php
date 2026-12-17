@extends('admin.layout')
@section('title', 'Tarife v'.$c->version)
@section('content')
@php
    $r = $c->rates;
    $ed = $c->isEditable();
    $lines = fn (array $a) => collect($a)->map(fn ($v, $k) => $k.' = '.$v)->implode("\n");
    $mats = collect($r['materials'] ?? [])->map(fn ($m, $k) => $k.' | '.$m['label'].' | '.$m['density'].' | '.$m['price_kg'])->implode("\n");
@endphp
<div class="page-title"><div><p><a href="{{ route('admin.rates.index') }}">Tarife</a></p><h1>Versiunea {{ $c->version }}</h1><p>Toate valorile sunt în {{ $c->currency }}, fără TVA.</p></div>
<span class="tag {{ $c->status === 'aprobat' ? 'tag--ok' : '' }}" style="font-size:1rem">{{ $c->statusLabel() }}</span></div>
@if (str_contains(mb_strtolower($c->name), 'demo'))<div class="panel panel--warn"><p class="status status--warn">Date demonstrative</p><p class="small">Valorile acestei versiuni sunt exemple pentru staging. Nu le aprobați pentru oferte reale.</p></div>@endif
<form class="panel" method="post" action="{{ route('admin.rates.update', $c) }}">@csrf @method('PUT')
    <div class="field"><label for="name">Nume</label><input class="input" id="name" name="name" value="{{ old('name', $c->name) }}" maxlength="120" @disabled(! $ed)></div>
    <h2>Tarife orare ({{ $c->currency }}/h)</h2>
    <div class="grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
        @foreach ($hourly as $k => $l)<div class="field"><label for="h-{{ $k }}">{{ $l }}</label><input class="input" type="number" step="any" min="0" id="h-{{ $k }}" name="hourly[{{ $k }}]" value="{{ old('hourly.'.$k, $r['hourly'][$k] ?? 0) }}" @disabled(! $ed)></div>@endforeach
    </div>
    <h2>Zincare și marje</h2>
    <div class="grid" style="grid-template-columns:repeat(4,minmax(0,1fr))">
        <div class="field"><label for="zk">Zincare ({{ $c->currency }}/kg)</label><input class="input" type="number" step="any" min="0" id="zk" name="zinc_per_kg" value="{{ old('zinc_per_kg', $r['zinc']['per_kg'] ?? 0) }}" @disabled(! $ed)></div>
        <div class="field"><label for="zm">Zincare, minim pe lot ({{ $c->currency }})</label><input class="input" type="number" step="any" min="0" id="zm" name="zinc_min_lot" value="{{ old('zinc_min_lot', $r['zinc']['min_lot'] ?? 0) }}" @disabled(! $ed)></div>
        <div class="field"><label for="mp">Marjă piese (%)</label><input class="input" type="number" step="any" min="0" id="mp" name="margin_percent" value="{{ old('margin_percent', $r['margin_percent'] ?? 0) }}" @disabled(! $ed)></div>
        <div class="field"><label for="tm">Marjă ștanță (%)</label><input class="input" type="number" step="any" min="0" id="tm" name="tool_margin_percent" value="{{ old('tool_margin_percent', $r['tool_margin_percent'] ?? 0) }}" @disabled(! $ed)></div>
    </div>
    <div class="field"><label for="materials">Materiale: <code>cheie | denumire standard | densitate kg/dm³ | preț {{ $c->currency }}/kg</code>, câte unul pe rând. Denumirea apare în PDF în orice limbă: folosiți marca standardizată (de ex. DC01 (EN 10130)), nu text în română.</label><textarea class="textarea" id="materials" name="materials" rows="7" style="font-family:monospace" @disabled(! $ed)>{{ old('materials', $mats) }}</textarea></div>
    <div class="grid" style="grid-template-columns:1fr 1fr">
        <div class="field"><label for="transport">Transport ({{ $c->currency }}/kg): <code>COD_ȚARĂ = valoare</code>, plus <code>default</code></label><textarea class="textarea" id="transport" name="transport" rows="6" style="font-family:monospace" @disabled(! $ed)>{{ old('transport', $lines($r['transport_per_kg'] ?? [])) }}</textarea></div>
        <div class="field"><label for="fx">Cursuri: <code>MONEDĂ = unități pentru 1 {{ $c->currency }}</code></label><textarea class="textarea" id="fx" name="fx" rows="6" style="font-family:monospace" @disabled(! $ed)>{{ old('fx', $lines($r['fx'] ?? [])) }}</textarea></div>
    </div>
    <div class="field"><label for="notes">Note (sursa prețurilor, data cotației furnizorilor)</label><textarea class="textarea" id="notes" name="notes" rows="2" @disabled(! $ed)>{{ old('notes', $c->notes) }}</textarea></div>
    @if ($ed)<button class="btn" type="submit">Salvează ciorna</button>@endif
</form>
@if (auth()->user()->isAdmin())
<div class="panel">
    @if ($ed)<form method="post" action="{{ route('admin.rates.approve', $c) }}" data-confirm="Aprobați versiunea {{ $c->version }}? După aprobare nu se mai poate modifica.">@csrf<button class="btn" type="submit">Aprob versiunea {{ $c->version }}</button></form>
    @elseif ($c->status === 'aprobat')<form method="post" action="{{ route('admin.rates.retire', $c) }}">@csrf<button class="btn btn--line btn--sm" type="submit">Retrage versiunea</button></form>@endif
</div>
@endif
@endsection

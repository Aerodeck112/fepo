@extends('admin.layout')
@section('title', $o->number())
@section('content')
@php
    use App\Services\Offers\Calculator;
    $u = auth()->user();
    $in = old('in', $o->inputs ?? []);
    $r = $o->result ?? [];
    $edit = $o->isEditable() && $u->can_('offers.edit');
    $F = Calculator::FIELDS;
    $mats = $o->rateCard?->rates['materials'] ?? [];
    $fmt = fn ($v, $d = 2) => number_format((float) $v, $d, ',', '.');
    $partLabels = ['material' => 'Material', 'machine' => 'Timp mașină', 'setup' => 'Reglaj', 'control' => 'Control', 'zinc' => 'Zincare', 'packaging' => 'Ambalare', 'transport' => 'Transport', 'tool' => 'Amortizare ștanță'];
    $field = function ($k, $type = 'number', $step = 'any') use ($in, $F, $edit, $r) {
        $v = e($in[$k] ?? '');
        $unit = $F[$k][1] ? ' <span class="muted">('.e($F[$k][1]).')</span>' : '';
        $missing = in_array($k, $r['missing'] ?? [], true) ? ' style="border-color:#c0392b"' : '';
        return '<div class="field"><label for="in-'.$k.'">'.e($F[$k][0]).$unit.'</label><input class="input" type="'.$type.'" step="'.$step.'" min="0" id="in-'.$k.'" name="in['.$k.']" value="'.$v.'"'.($edit ? '' : ' disabled').$missing.'></div>';
    };
@endphp
<div class="page-title"><div><p><a href="{{ route('admin.quotes.show', $q) }}">{{ $q->reference }}</a> · <a href="{{ route('admin.offers.index') }}">Oferte</a></p>
<h1>Oferta {{ $o->number() }}</h1><p>{{ $q->company ?: $q->name }} · limba clientului {{ strtoupper($q->locale) }} · tarife v{{ $o->rateCard?->version ?? '—' }}</p></div>
<span class="tag {{ $o->status === 'trimisa' ? 'tag--ok' : ($o->status === 'aprobata' ? 'tag--info' : '') }}" style="font-size:1rem">{{ $o->statusLabel() }}</span></div>

<div class="grid" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr)">
<div>
<form class="panel" method="post" action="{{ route('admin.offers.update', [$q, $o]) }}">@csrf @method('PUT')
    <h2>Ipoteze tehnice</h2>
    <p class="small muted">Valorile le stabilește inginerul din desen și din discuția cu clientul. Sistemul nu le deduce din fișierele CAD. Câmpurile marcate cu roșu lipsesc pentru procesul ales.</p>
    <div class="grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
        <div class="field"><label for="in-process">{{ $F['process'][0] }}</label><select class="select" id="in-process" name="in[process]" @disabled(! $edit)><option value="">—</option>@foreach (Calculator::PROCESSES as $k => $l)<option value="{{ $k }}" @selected(($in['process'] ?? '') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="in-material">{{ $F['material'][0] }}</label><select class="select" id="in-material" name="in[material]" @disabled(! $edit)><option value="">—</option>@foreach ($mats as $k => $m)<option value="{{ $k }}" @selected(($in['material'] ?? '') === $k)>{{ $m['label'] }}</option>@endforeach</select></div>
        {!! $field('thickness_mm') !!}
        {!! $field('strip_pitch_mm') !!}
        {!! $field('strip_width_mm') !!}
        {!! $field('parts_per_stroke', 'number', '1') !!}
        {!! $field('gross_mass_kg') !!}
        {!! $field('net_mass_kg') !!}
        {!! $field('scrap_percent') !!}
        {!! $field('cycle_time_s') !!}
        {!! $field('setup_hours') !!}
        {!! $field('lot_size', 'number', '1') !!}
        {!! $field('control_hours_per_lot') !!}
        {!! $field('packaging_per_piece') !!}
        <div class="field"><label for="in-transport_country">{{ $F['transport_country'][0] }}</label><input class="input" id="in-transport_country" name="in[transport_country]" maxlength="2" value="{{ $in['transport_country'] ?? '' }}" placeholder="de ex. HU" @disabled(! $edit)></div>
    </div>
    <label class="check"><input type="checkbox" name="in[zinc]" value="1" @checked(! empty($in['zinc'])) @disabled(! $edit)> <span>Piesa se zincuiește electrolitic</span></label>

    <h2 style="margin-top:1.5rem">Ștanța</h2>
    <div class="grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
        {!! $field('tool_design_hours') !!}
        {!! $field('tool_making_hours') !!}
        {!! $field('tool_edm_hours') !!}
        {!! $field('tool_material_cost') !!}
        <div class="field"><label for="in-tool_mode">{{ $F['tool_mode'][0] }}</label><select class="select" id="in-tool_mode" name="in[tool_mode]" @disabled(! $edit)>@foreach (Calculator::TOOL_MODES as $k => $l)<option value="{{ $k }}" @selected(($in['tool_mode'] ?? 'separat') === $k)>{{ $l }}</option>@endforeach</select></div>
        {!! $field('tool_amortization_qty', 'number', '1') !!}
    </div>

    <h2 style="margin-top:1.5rem">Comercial</h2>
    <div class="grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
        <div class="field"><label for="in-tiers">{{ $F['tiers'][0] }}</label><input class="input" id="in-tiers" name="in[tiers]" value="{{ $in['tiers'] ?? '' }}" placeholder="1000, 5000, 20000" @disabled(! $edit)></div>
        {!! $field('margin_percent') !!}
        <div class="field"><label for="currency">Moneda</label><select class="select" id="currency" name="currency" @disabled(! $edit)>@foreach (\App\Models\Offer::CURRENCIES as $c)<option @selected(old('currency', $o->currency) === $c)>{{ $c }}</option>@endforeach</select></div>
        <div class="field"><label for="rate_card_id">Versiunea de tarife</label><select class="select" id="rate_card_id" name="rate_card_id" @disabled(! $edit)>@foreach ($cards as $c)<option value="{{ $c->id }}" @selected($o->rate_card_id === $c->id)>v{{ $c->version }} – {{ $c->name }}</option>@endforeach</select></div>
        <div class="field"><label for="issuer">Firma ofertantă</label><select class="select" id="issuer" name="issuer_company_id" @disabled(! $edit)>@foreach ($companies as $c)<option value="{{ $c->id }}" @selected($o->issuer_company_id === $c->id)>{{ $c->legal_name ?: $c->name }}</option>@endforeach</select></div>
        <div class="field"><label for="locale">Limba ofertei</label><select class="select" id="locale" name="locale" @disabled(! $edit)>@foreach (array_keys(\App\Support\Locales::all()) as $l)<option @selected($o->locale === $l)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="validity_days">Valabilitate (zile)</label><input class="input" type="number" min="1" max="365" id="validity_days" name="validity_days" value="{{ old('validity_days', $o->validity_days) }}" @disabled(! $edit)></div>
        <div class="field"><label for="lead_time">Termen de livrare aprobat</label><input class="input" id="lead_time" name="lead_time" maxlength="190" value="{{ old('lead_time', $o->lead_time) }}" placeholder="în limba ofertei" @disabled(! $edit)></div>
        <div class="field"><label for="payment_terms">Condiții de plată</label><input class="input" id="payment_terms" name="payment_terms" maxlength="190" value="{{ old('payment_terms', $o->payment_terms) }}" placeholder="în limba ofertei" @disabled(! $edit)></div>
        <div class="field"><label for="incoterm">Incoterm</label><input class="input" id="incoterm" name="incoterm" maxlength="60" value="{{ old('incoterm', $o->incoterm) }}" placeholder="de ex. EXW Nazna, DAP Győr" @disabled(! $edit)></div>
    </div>
    <div class="field"><label for="client_notes">Note pentru client (apar în PDF, în limba ofertei)</label><textarea class="textarea" id="client_notes" name="client_notes" rows="3" maxlength="3000" @disabled(! $edit)>{{ old('client_notes', $o->client_notes) }}</textarea></div>
    <div class="field"><label for="internal_notes">Note interne (nu apar în PDF)</label><textarea class="textarea" id="internal_notes" name="internal_notes" rows="2" maxlength="3000" @disabled(! $edit)>{{ old('internal_notes', $o->internal_notes) }}</textarea></div>
    @if ($edit)<button class="btn" type="submit">Salvează și recalculează</button>@endif
</form>

<div class="panel"><h2>Calcul</h2>
@if (! ($r['ok'] ?? false))
    <p class="status status--warn">Calculul nu este complet.</p>
    @if (! empty($r['missing']))<p>Lipsesc: <strong>{{ collect($r['missing'])->map(fn ($k) => $F[$k][0] ?? $k)->implode(', ') }}</strong>. Completați-le sau cereți clarificări clientului.</p>@endif
    @foreach ($r['errors'] ?? [] as $e)<p class="small">{{ $e }}</p>@endforeach
@else
    @if ($r['tool'])
        <p><strong>Ștanța:</strong> {{ $fmt($r['tool']['total']) }} {{ $r['currency'] }} ({{ $r['tool']['mode'] === 'separat' ? 'cost unic, separat' : 'amortizată pe '.$fmt($r['tool']['amortization_qty'], 0).' buc.' }}) – proiectare {{ $fmt($r['tool']['parts']['design']) }}, execuție {{ $fmt($r['tool']['parts']['making']) }}, electroeroziune {{ $fmt($r['tool']['parts']['edm']) }}, materiale {{ $fmt($r['tool']['parts']['material']) }}</p>
    @endif
    <div class="table-wrap"><table class="t">
        <thead><tr><th>Cantitate</th>@foreach ($partLabels as $l)<th class="num">{{ $l }}</th>@endforeach<th class="num">Marjă</th><th class="num">Preț/buc.</th><th class="num">Valoare</th></tr></thead>
        <tbody>@foreach ($r['tiers'] as $t)<tr><td>{{ $fmt($t['qty'], 0) }} <span class="small muted">({{ $t['lots'] }} {{ $t['lots'] === 1 ? 'lot' : 'loturi' }})</span></td>@foreach (array_keys($partLabels) as $k)<td class="num small">{{ $fmt($t['parts'][$k], 4) }}</td>@endforeach<td class="num small">{{ $fmt($t['margin'], 4) }}</td><td class="num"><strong>{{ $fmt($t['price'], 4) }}</strong></td><td class="num">{{ $fmt($t['total']) }}</td></tr>@endforeach</tbody>
    </table></div>
    <p class="small muted">Monedă {{ $r['currency'] }}, curs {{ $r['fx'] }}, marjă {{ $r['margin_percent'] }} %, masă brută calculată {{ $r['gross_mass_kg'] }} kg/buc., tarife v{{ $r['rate_card'] }}.</p>
@endif
</div>
</div>

<div>
    <div class="panel"><h2>Aprobări</h2>
        <p>Tehnic: @if ($o->engineer_approved_at)<span class="tag tag--ok">validat</span> {{ $o->engineerApprover?->name }}, {{ $o->engineer_approved_at->format('d.m.Y H:i') }}@else<span class="tag">nevalidat</span>@endif</p>
        <p>Comercial: @if ($o->sales_approved_at)<span class="tag tag--ok">aprobat</span> {{ $o->salesApprover?->name }}, {{ $o->sales_approved_at->format('d.m.Y H:i') }}@else<span class="tag">neaprobat</span>@endif</p>
        @if ($o->isEditable())
            @if ($u->can_('offers.approve_tech') && ! $o->engineer_approved_at)<form method="post" action="{{ route('admin.offers.approve_tech', [$q, $o]) }}">@csrf<button class="btn btn--sm" type="submit" @disabled(! ($r['ok'] ?? false))>Validez ipotezele tehnice</button></form>@endif
            @if ($u->can_('offers.approve_sales') && $o->engineer_approved_at)<form method="post" action="{{ route('admin.offers.approve_sales', [$q, $o]) }}" style="margin-top:.5rem">@csrf<button class="btn btn--sm" type="submit">Aprob comercial și generez PDF-ul</button></form>@endif
        @endif
        @if ($o->status === 'aprobata')
            @if ($u->can_('offers.send'))<form method="post" action="{{ route('admin.offers.send', [$q, $o]) }}" data-confirm="Trimiteți oferta {{ $o->number() }} la {{ $q->email }}?" style="margin-top:.5rem">@csrf<button class="btn" type="submit">Trimite clientului</button></form>@endif
            @if ($u->can_('offers.approve_sales'))<form method="post" action="{{ route('admin.offers.reopen', [$q, $o]) }}" style="margin-top:.5rem">@csrf<button class="btn btn--line btn--sm" type="submit">Redeschide pentru corecturi</button></form>@endif
        @endif
        @if ($o->sent_at)<p class="small">Trimisă la {{ $o->sent_to }}, {{ $o->sent_at->format('d.m.Y H:i') }}.</p>@endif
        <p style="margin-top:.8rem"><a class="btn btn--line btn--sm" href="{{ route('admin.offers.pdf', [$q, $o]) }}" target="_blank" rel="noopener">{{ $o->pdf_path ? 'PDF final' : 'Previzualizare PDF (ciornă)' }}</a></p>
        @if ($o->pdf_sha256)<p class="small muted">SHA-256 {{ substr($o->pdf_sha256, 0, 16) }}…</p>@endif
    </div>

    <div class="panel"><h2>Revizii</h2>
        <ul>@foreach ($history as $h)<li>@if ($h->id === $o->id)<strong>R{{ $h->revision }}</strong>@else<a href="{{ route('admin.offers.edit', [$q, $h]) }}">R{{ $h->revision }}</a>@endif – {{ $h->statusLabel() }}@if ($h->sent_at), trimisă {{ $h->sent_at->format('d.m.Y') }}@endif</li>@endforeach</ul>
        @if ($u->can_('offers.edit') && ! $history->contains('status', 'ciorna'))<form method="post" action="{{ route('admin.offers.store', $q) }}">@csrf<button class="btn btn--line btn--sm" type="submit">Revizie nouă (R{{ $history->max('revision') + 1 }})</button></form>@endif
    </div>

    @if ($u->can_('quotes.manage'))
    @include('admin.offers._clarify', ['q' => $q, 'suggested' => $suggested])
    @endif
</div>
</div>
@endsection

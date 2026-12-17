@extends('admin.layout')
@section('title', 'Rapoarte CRM')
@section('content')
@php
    use App\Models\Crm\CrmOpportunity; use App\Services\Crm\Reports;
    $c = $r['conversion']; $pct = fn ($v) => $v === null ? '—' : number_format($v, 1, ',', '').' %';
    $money = fn (array $sums) => $sums ? collect($sums)->map(fn ($v, $cur) => number_format($v, 2, ',', '.').' '.($cur === '?' ? '(fără monedă)' : $cur))->implode(' · ') : '—';
@endphp
<div class="page-title"><div><h1>Rapoarte CRM</h1><p>Perioada {{ $r['from']->format('d.m.Y') }} – {{ $r['to']->format('d.m.Y') }}</p></div>
<a class="btn btn--line" href="{{ route('admin.crm.reports.export', ['from' => $r['from']->format('Y-m-d'), 'to' => $r['to']->format('Y-m-d')]) }}">Export CSV</a></div>
<form class="filters" method="get">
    <div class="field"><label for="from">De la</label><input class="input" type="date" id="from" name="from" value="{{ $r['from']->format('Y-m-d') }}"></div>
    <div class="field"><label for="to">Până la</label><input class="input" type="date" id="to" name="to" value="{{ $r['to']->format('Y-m-d') }}"></div>
    <button class="btn btn--line" type="submit">Aplică perioada</button>
</form>
<dl class="grid" style="margin:0 0 1.5rem">
    <div class="stat"><dt>Cereri primite în perioadă</dt><dd>{{ $r['requests']['total'] }}</dd></div>
    <div class="stat"><dt>Lead → oportunitate</dt><dd>{{ $pct($c['rate_lead_opportunity']) }}</dd></div>
    <div class="stat"><dt>Oportunitate → aprobat</dt><dd>{{ $pct($c['rate_opportunity_won']) }}</dd></div>
    <div class="stat"><dt>Timp mediu până la primul răspuns</dt><dd>{{ Reports::duration($r['first_response']['avg_minutes']) }}</dd></div>
    <div class="stat"><dt>Proiecte active (prezent)</dt><dd>{{ $r['projects_active'] }}</dd></div>
</dl>
<div class="grid">
    <div class="panel"><h2>Cereri primite pe luni</h2>@include('admin.crm.partials.bars', ['rows' => $r['requests']['per_month'], 'caption' => 'Numărul de cereri primite în fiecare lună', 'head' => 'Luna'])</div>
    <div class="panel"><h2>Cereri după formular</h2>@include('admin.crm.partials.bars', ['rows' => $r['requests']['by_kind'], 'caption' => 'Cereri după tipul formularului', 'head' => 'Formular'])</div>
    <div class="panel"><h2>Surse lead-uri</h2>@include('admin.crm.partials.bars', ['rows' => $r['sources'], 'caption' => 'Lead-uri după sursă', 'head' => 'Sursă'])</div>
    <div class="panel"><h2>Campanii (sursă / mediu / campanie)</h2>@include('admin.crm.partials.bars', ['rows' => $r['campaigns'], 'caption' => 'Lead-uri după campania UTM', 'head' => 'Campanie'])</div>
</div>
<div class="panel"><h2>Conversie</h2>
    <div class="table-wrap"><table class="t"><thead><tr><th>Pas</th><th class="num">Număr</th><th class="num">Rată</th></tr></thead><tbody>
        <tr><td>Lead-uri primite</td><td class="num">{{ $c['leads'] }}</td><td class="num">—</td></tr>
        <tr><td>Lead-uri devenite oportunitate</td><td class="num">{{ $c['lead_to_opportunity'] }}</td><td class="num">{{ $pct($c['rate_lead_opportunity']) }}</td></tr>
        <tr><td>Lead-uri ajunse la „Aprobat” sau mai departe</td><td class="num">{{ $c['lead_to_won'] }}</td><td class="num">{{ $pct($c['rate_lead_won']) }}</td></tr>
        <tr><td>Oportunități create în perioadă</td><td class="num">{{ $c['opportunities'] }}</td><td class="num">—</td></tr>
        <tr><td>Oportunități aprobate (Aprobat, În execuție, Finalizat)</td><td class="num">{{ $c['won'] }}</td><td class="num">{{ $pct($c['rate_opportunity_won']) }}</td></tr>
        <tr><td>Oportunități pierdute</td><td class="num">{{ $c['lost'] }}</td><td class="num">{{ $pct($c['opportunities'] ? round($c['lost'] * 100 / $c['opportunities'], 1) : null) }}</td></tr>
    </tbody></table></div>
    <p class="hint">Ratele se calculează pe lead-urile și oportunitățile create în perioada aleasă.</p>
</div>
<div class="grid">
    <div class="panel"><h2>Valori</h2><dl class="kv">
        <dt>Oportunități deschise (prezent)</dt><dd>{{ $r['open']['count'] }}</dd>
        <dt>Valoare estimată totală</dt><dd><strong>{{ $money($r['open']['value']) }}</strong></dd>
        <dt>Deschise fără valoare estimată</dt><dd>{{ $r['open']['without_value'] }}</dd>
        <dt>Oferte acceptate în perioadă</dt><dd>{{ $r['accepted']['count'] }}</dd>
        <dt>Valoarea ofertelor acceptate</dt><dd><strong>{{ $money($r['accepted']['value']) }}</strong></dd>
        <dt>Acceptate fără valoare completată</dt><dd>{{ $r['accepted']['without_value'] }}</dd>
    </dl><p class="hint">Sunt însumate doar valorile introduse de personal, separat pe fiecare monedă. Nimic nu este estimat automat.</p></div>
    <div class="panel"><h2>Primul răspuns</h2><dl class="kv">
        <dt>Timp mediu</dt><dd><strong>{{ Reports::duration($r['first_response']['avg_minutes']) }}</strong></dd>
        <dt>Oportunități măsurate</dt><dd>{{ $r['first_response']['measured'] }}</dd>
        <dt>Fără răspuns consemnat</dt><dd>{{ $r['first_response']['pending'] }}</dd>
    </dl><p class="hint">Primul răspuns = prima ieșire din „Cerere nouă” sau primul apel / email / întâlnire consemnat în istoric.</p></div>
</div>
<div class="grid">
    <div class="panel"><h2>Oportunități pe etape (prezent)</h2>@include('admin.crm.partials.bars', ['rows' => $r['stages'], 'caption' => 'Numărul curent de oportunități în fiecare etapă', 'head' => 'Etapă'])</div>
    <div class="panel"><h2>Distribuție pe țări</h2>@include('admin.crm.partials.bars', ['rows' => $r['countries'], 'caption' => 'Oportunități după țară', 'head' => 'Țară'])</div>
    <div class="panel"><h2>Servicii solicitate</h2>@include('admin.crm.partials.bars', ['rows' => $r['services'], 'caption' => 'Oportunități după serviciul solicitat', 'head' => 'Serviciu'])</div>
</div>
@endsection

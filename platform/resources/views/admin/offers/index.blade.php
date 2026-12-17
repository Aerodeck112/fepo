@extends('admin.layout')
@section('title', 'Oferte')
@section('content')
<div class="page-title"><div><h1>Oferte tehnico-comerciale</h1><p>Fiecare ofertă pornește dintr-o cerere. Reviziile trimise rămân în istoric.</p></div></div>
<form class="filters" method="get">
    <div class="field"><label for="st">Stare</label><select class="select" id="st" name="status"><option value="">Toate</option>@foreach (\App\Models\Offer::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Număr</th><th>Client</th><th>Ofertant</th><th>Preț (prima treaptă)</th><th>Stare</th><th>Actualizată</th></tr></thead>
<tbody>
@forelse ($items as $o)
@php $t = $o->result['tiers'][0] ?? null; @endphp
<tr>
    <td><a href="{{ route('admin.offers.edit', [$o->quote, $o]) }}"><strong>{{ $o->number() }}</strong></a></td>
    <td>{{ $o->quote->company ?: '—' }}<br><span class="small muted">{{ $o->quote->name }}, {{ strtoupper($o->locale) }}</span></td>
    <td class="small">{{ $o->issuer?->name ?? '—' }}</td>
    <td class="num">@if ($t){{ number_format($t['price'], 4, ',', '.') }} {{ $o->currency }} × {{ number_format($t['qty'], 0, ',', '.') }}@else — @endif</td>
    <td><span class="tag {{ $o->status === 'trimisa' ? 'tag--ok' : ($o->status === 'aprobata' ? 'tag--info' : '') }}">{{ $o->statusLabel() }}</span></td>
    <td class="small">{{ $o->updated_at->format('d.m.Y H:i') }}</td>
</tr>
@empty
<tr><td colspan="6" class="muted">Nicio ofertă. O ofertă se creează din pagina unei cereri.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

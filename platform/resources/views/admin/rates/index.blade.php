@extends('admin.layout')
@section('title', 'Tarife')
@section('content')
<div class="page-title"><div><h1>Tarife pentru ofertare</h1><p>Ofertele folosesc doar versiuni aprobate. O versiune aprobată nu se mai modifică: pentru corecturi creați o versiune nouă, pornind de la ultima.</p></div>
<form method="post" action="{{ route('admin.rates.store') }}">@csrf<button class="btn" type="submit">Versiune nouă</button></form></div>
<div class="table-wrap"><table class="t">
<thead><tr><th>Versiune</th><th>Nume</th><th>Stare</th><th>Aprobată</th><th>Oferte</th></tr></thead>
<tbody>
@forelse ($items as $c)
<tr>
    <td><a href="{{ route('admin.rates.edit', $c) }}"><strong>v{{ $c->version }}</strong></a></td>
    <td>{{ $c->name }}</td>
    <td><span class="tag {{ $c->status === 'aprobat' ? 'tag--ok' : '' }}">{{ $c->statusLabel() }}</span></td>
    <td class="small">{{ $c->approved_at ? $c->approved_at->format('d.m.Y').', '.$c->approver?->name : '—' }}</td>
    <td class="num">{{ \App\Models\Offer::where('rate_card_id', $c->id)->count() }}</td>
</tr>
@empty
<tr><td colspan="5" class="muted">Nicio versiune de tarife. Creați prima versiune, completați prețurile reale și cereți aprobarea administratorului.</td></tr>
@endforelse
</tbody></table></div>
@endsection

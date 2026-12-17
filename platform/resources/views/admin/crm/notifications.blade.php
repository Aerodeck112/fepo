@extends('admin.layout')
@section('title', 'Notificări')
@section('content')
<div class="page-title"><div><h1>Notificări</h1><p>Alocări, cereri noi și sarcini. Apar doar în panou; nu se trimit pe email.</p></div>
<form method="post" action="{{ route('admin.crm.notifications.read-all') }}">@csrf<button class="btn btn--line" type="submit">Marchează toate ca citite</button></form></div>
<div class="table-wrap"><table class="t">
<thead><tr><th>Notificare</th><th>Data</th><th>Stare</th><th></th></tr></thead>
<tbody>
@forelse ($items as $n)
<tr>
    <td>@if ($n->read_at){{ $n->title }}@else<strong>{{ $n->title }}</strong>@endif</td>
    <td class="small">{{ $n->created_at->format('d.m.Y H:i') }}</td>
    <td>@if ($n->read_at)<span class="tag">citită</span>@else<span class="tag tag--info">nouă</span>@endif</td>
    <td><form method="post" action="{{ route('admin.crm.notifications.read', $n) }}">@csrf<button class="btn btn--line btn--sm" type="submit">{{ $n->url ? 'Deschide' : 'Marchează citită' }}</button></form></td>
</tr>
@empty
<tr><td colspan="4" class="muted">Nicio notificare.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

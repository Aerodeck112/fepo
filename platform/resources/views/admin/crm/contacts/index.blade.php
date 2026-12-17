@extends('admin.layout')
@section('title', 'Contacte')
@section('content')
<div class="page-title"><div><h1>Contacte</h1><p>Persoanele de contact ale companiilor</p></div>
@if (auth()->user()->can_('crm.manage'))<a class="btn" href="{{ route('admin.crm.contacts.create') }}">Contact nou</a>@endif</div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="nume, email, telefon, companie"></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Nume</th><th>Companie</th><th>Funcție</th><th>Email</th><th>Telefon</th></tr></thead>
<tbody>
@forelse ($items as $c)
<tr>
    <td><a href="{{ route('admin.crm.contacts.show', $c) }}"><strong>{{ $c->name }}</strong></a></td>
    <td>@if ($c->company)<a href="{{ route('admin.crm.companies.show', $c->company) }}">{{ $c->company->name }}</a>@else — @endif</td>
    <td class="small">{{ $c->position ?: '—' }}</td>
    <td class="small">{{ $c->email ?: '—' }}</td>
    <td class="small">{{ $c->phone ?: '—' }}</td>
</tr>
@empty
<tr><td colspan="5" class="muted">Niciun contact.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

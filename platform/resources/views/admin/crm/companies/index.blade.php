@extends('admin.layout')
@section('title', 'Companii')
@section('content')
<div class="page-title"><div><h1>Companii</h1><p>Clienți și potențiali clienți</p></div>
@if (auth()->user()->can_('crm.manage'))<a class="btn" href="{{ route('admin.crm.companies.create') }}">Companie nouă</a>@endif</div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="denumire, CUI, domeniu, localitate"></div>
    <div class="field"><label for="country">Țară</label><input class="input" id="country" name="country" maxlength="2" value="{{ request('country') }}" style="max-width:6rem" placeholder="RO"></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Companie</th><th>CUI / TVA</th><th>Țară, localitate</th><th>Site</th><th class="num">Contacte</th><th class="num">Oportunități</th><th>Responsabil</th></tr></thead>
<tbody>
@forelse ($items as $c)
<tr>
    <td><a href="{{ route('admin.crm.companies.show', $c) }}"><strong>{{ $c->name }}</strong></a></td>
    <td class="small">{{ $c->vat ?: '—' }}</td>
    <td class="small">{{ $c->country ?: '—' }}@if ($c->city), {{ $c->city }}@endif</td>
    <td class="small">{{ $c->domain ?: '—' }}</td>
    <td class="num">{{ $c->contacts_count }}</td>
    <td class="num">{{ $c->opportunities_count }}</td>
    <td class="small">{{ $c->owner?->name ?? '—' }}</td>
</tr>
@empty
<tr><td colspan="7" class="muted">Nicio companie.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

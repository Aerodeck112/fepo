@extends('admin.layout')
@section('title', 'Proiecte')
@section('content')
@php use App\Models\Crm\CrmProject; $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><h1>Proiecte</h1><p>Create automat când o oportunitate ajunge „În execuție” sau adăugate manual</p></div></div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="titlu, companie"></div>
    <div class="field"><label for="st">Stare</label><select class="select" id="st" name="status"><option value="">Toate</option><option value="active" @selected(request('status') === 'active')>Doar active</option>@foreach (CrmProject::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Proiect</th><th>Companie</th><th>Stare</th><th>Început</th><th>Sfârșit</th><th>Oportunitate</th></tr></thead>
<tbody>
@forelse ($items as $p)
<tr>
    <td><a href="{{ route('admin.crm.projects.show', $p) }}"><strong>{{ $p->title }}</strong></a></td>
    <td>{{ $p->company?->name ?? '—' }}</td>
    <td><span class="tag {{ $p->status === 'activ' ? 'tag--info' : ($p->status === 'finalizat' ? 'tag--ok' : '') }}">{{ $p->statusLabel() }}</span></td>
    <td class="small">{{ $p->start_date?->format('d.m.Y') ?? '—' }}</td>
    <td class="small">{{ $p->end_date?->format('d.m.Y') ?? '—' }}</td>
    <td class="small">@if ($p->opportunity)<a href="{{ route('admin.crm.opportunities.show', $p->opportunity) }}">#{{ $p->opportunity->id }}</a>@else — @endif</td>
</tr>
@empty
<tr><td colspan="6" class="muted">Niciun proiect.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@if ($canManage)
<form class="panel" method="post" action="{{ route('admin.crm.projects.store') }}" style="max-width:860px;margin-top:1.5rem">@csrf
    <h2>Proiect nou (manual)</h2>
    <div class="grid-2">
        <div class="field"><label for="p-title">Titlu</label><input class="input" id="p-title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
        <div class="field"><label for="p-company">Companie</label><select class="select" id="p-company" name="company_id"><option value="">—</option>@foreach ($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    </div>
    <button class="btn btn--line" type="submit">Creează proiectul</button>
</form>
@endif
@endsection

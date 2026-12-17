@extends('admin.layout')
@section('title', 'Oportunități')
@section('content')
@php use App\Models\Crm\CrmOpportunity; @endphp
<div class="page-title"><div><h1>Oportunități</h1></div>
<div class="btn-row"><a class="btn btn--line" href="{{ route('admin.crm.opportunities.board') }}">Vezi ca pipeline</a>@if (auth()->user()->can_('crm.manage'))<a class="btn" href="{{ route('admin.crm.opportunities.create') }}">Oportunitate nouă</a>@endif</div></div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="titlu, companie"></div>
    <div class="field"><label for="stg">Etapă</label><select class="select" id="stg" name="stage"><option value="">Toate</option><option value="open" @selected(request('stage') === 'open')>Doar deschise</option>@foreach (CrmOpportunity::STAGES as $k => $l)<option value="{{ $k }}" @selected(request('stage') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="as">Responsabil</label><select class="select" id="as" name="assignee"><option value="">Oricine</option><option value="me" @selected(request('assignee') === 'me')>Doar ale mele</option><option value="none" @selected(request('assignee') === 'none')>Nealocate</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(request('assignee') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="field"><label for="pr">Prioritate</label><select class="select" id="pr" name="priority"><option value="">Toate</option>@foreach (\App\Models\Crm\Concerns::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected(request('priority') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Oportunitate</th><th>Companie</th><th>Etapă</th><th>Prioritate</th><th>Responsabil</th><th>Termen</th><th class="num">Valoare estimată</th><th>Creată</th></tr></thead>
<tbody>
@forelse ($items as $o)
<tr>
    <td><a href="{{ route('admin.crm.opportunities.show', $o) }}"><strong>{{ $o->title }}</strong></a></td>
    <td>{{ $o->company?->name ?? '—' }}</td>
    <td><span class="tag stage stage--{{ $o->stage }}">{{ $o->stageLabel() }}</span></td>
    <td class="small">{{ $o->priorityLabel() }}</td>
    <td class="small">{{ $o->assignee?->name ?? '—' }}</td>
    <td class="small">@if ($o->due_date)<span class="{{ $o->isOverdue() ? 'tag tag--err' : '' }}">{{ $o->due_date->format('d.m.Y') }}</span>@else — @endif</td>
    <td class="num">{{ CrmOpportunity::money($o->estimated_value, $o->currency) }}</td>
    <td class="small">{{ $o->created_at->format('d.m.Y') }}</td>
</tr>
@empty
<tr><td colspan="8" class="muted">Nicio oportunitate pentru filtrele alese.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

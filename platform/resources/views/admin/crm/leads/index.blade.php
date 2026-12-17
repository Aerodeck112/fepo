@extends('admin.layout')
@section('title', 'Lead-uri')
@section('content')
@php use App\Models\Crm\CrmLead; @endphp
<div class="page-title"><div><h1>Lead-uri</h1><p>Toate solicitările intrate, cu sursa lor</p></div>
@if (auth()->user()->can_('crm.manage'))<a class="btn" href="{{ route('admin.crm.leads.create') }}">Lead nou</a>@endif</div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="companie, contact, campanie"></div>
    <div class="field"><label for="st">Stare</label><select class="select" id="st" name="status"><option value="">Toate</option>@foreach (CrmLead::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="fk">Formular</label><select class="select" id="fk" name="form_kind"><option value="">Toate</option>@foreach (CrmLead::FORM_KINDS as $k => $l)<option value="{{ $k }}" @selected(request('form_kind') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="src">Sursă</label><select class="select" id="src" name="source"><option value="">Toate</option>@foreach ($sources as $s)<option value="{{ $s }}" @selected(request('source') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="field"><label for="from">De la</label><input class="input" type="date" id="from" name="from" value="{{ request('from') }}"></div>
    <div class="field"><label for="to">Până la</label><input class="input" type="date" id="to" name="to" value="{{ request('to') }}"></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Lead</th><th>Data</th><th>Contact</th><th>Formular</th><th>Sursă</th><th>Campanie</th><th>Stare</th></tr></thead>
<tbody>
@forelse ($items as $l)
<tr>
    <td><a href="{{ route('admin.crm.leads.show', $l) }}"><strong>{{ $l->company?->name ?? $l->contact?->name ?? 'Lead #'.$l->id }}</strong></a>@if ($l->quote)<br><span class="small muted">{{ $l->quote->reference }}</span>@endif</td>
    <td class="small">{{ $l->created_at->format('d.m.Y H:i') }}</td>
    <td class="small">{{ $l->contact?->name ?? '—' }}<br><span class="muted">{{ $l->contact?->email }}</span></td>
    <td class="small">{{ $l->kindLabel() }}</td>
    <td class="small">{{ $l->source }}@if ($l->utm_medium) / {{ $l->utm_medium }}@endif</td>
    <td class="small">{{ $l->utm_campaign ?: '—' }}</td>
    <td><span class="tag {{ ['nou' => 'tag--info', 'calificat' => 'tag--warn', 'convertit' => 'tag--ok', 'descalificat' => ''][$l->status] ?? '' }}">{{ $l->statusLabel() }}</span></td>
</tr>
@empty
<tr><td colspan="7" class="muted">Niciun lead pentru filtrele alese.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@endsection

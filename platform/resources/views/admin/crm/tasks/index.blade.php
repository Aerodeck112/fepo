@extends('admin.layout')
@section('title', 'Sarcini')
@section('content')
@php $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><h1>Sarcini</h1><p>{{ $scope === 'mine' ? 'Sarcinile alocate mie' : 'Sarcinile întregii echipe' }}</p></div>
<a class="btn btn--line" href="{{ route('admin.crm.calendar', ['scope' => $scope]) }}">Vezi în calendar</a></div>
<nav class="locale-tabs" aria-label="Filtru sarcini">
    <a href="{{ route('admin.crm.tasks.index', ['scope' => 'mine', 'state' => $state]) }}" @if ($scope === 'mine') aria-current="page" @endif>Ale mele</a>
    <a href="{{ route('admin.crm.tasks.index', ['scope' => 'all', 'state' => $state]) }}" @if ($scope === 'all') aria-current="page" @endif>Toate</a>
</nav>
<form class="filters" method="get"><input type="hidden" name="scope" value="{{ $scope }}">
    <div class="field"><label for="state">Stare</label><select class="select" id="state" name="state">@foreach (['open' => 'Deschise', 'done' => 'Finalizate', 'all' => 'Toate'] as $k => $l)<option value="{{ $k }}" @selected($state === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<div class="table-wrap"><table class="t">
<thead><tr><th>Sarcină</th><th>Legată de</th><th>Responsabil</th><th>Termen</th><th>Prioritate</th><th>Stare</th>@if ($canManage)<th></th>@endif</tr></thead>
<tbody>
@forelse ($items as $t)
<tr>
    <td><strong>{{ $t->title }}</strong>@if ($t->description)<br><span class="small muted pre">{{ \Illuminate\Support\Str::limit($t->description, 160) }}</span>@endif</td>
    <td class="small">@if ($t->subject)<a href="{{ $t->subject->crmUrl() }}">{{ \App\Models\Crm\Concerns::SUBJECT_LABELS[$t->subject->crmKey()] }}: {{ $t->subject->crmLabel() }}</a>@else — @endif</td>
    <td class="small">{{ $t->assignee?->name ?? '—' }}</td>
    <td class="small">{{ $t->due_at?->format('d.m.Y H:i') ?? '—' }}</td>
    <td class="small">{{ $t->priorityLabel() }}</td>
    <td>@if ($t->done_at)<span class="tag tag--ok">finalizată</span>@elseif ($t->isOverdue())<span class="tag tag--err">întârziată</span>@else<span class="tag">deschisă</span>@endif</td>
    @if ($canManage)<td><div class="btn-row">
        <form method="post" action="{{ route('admin.crm.tasks.complete', $t) }}">@csrf @if ($t->done_at)<input type="hidden" name="reopen" value="1">@endif<button class="btn btn--line btn--sm" type="submit">{{ $t->done_at ? 'Redeschide' : 'Finalizează' }}</button></form>
        <form method="post" action="{{ route('admin.crm.tasks.destroy', $t) }}" data-confirm="Ștergeți sarcina „{{ $t->title }}”?">@csrf @method('DELETE')<button class="link-btn link-btn--danger small" type="submit">șterge</button></form>
    </div></td>@endif
</tr>
@empty
<tr><td colspan="{{ $canManage ? 7 : 6 }}" class="muted">Nicio sarcină.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@if ($canManage)
<form class="panel" method="post" action="{{ route('admin.crm.tasks.store') }}" style="max-width:860px;margin-top:1.5rem">@csrf
    <h2>Sarcină nouă</h2>
    <p class="hint">Pentru o sarcină legată de o companie, o oportunitate sau un proiect, adăugați-o din pagina acelei înregistrări.</p>
    <div class="field"><label for="t-title">Ce este de făcut</label><input class="input" id="t-title" name="title" value="{{ old('title') }}" required maxlength="255"></div>
    <div class="field"><label for="t-desc">Detalii (opțional)</label><textarea class="textarea" id="t-desc" name="description" rows="2" maxlength="4000">{{ old('description') }}</textarea></div>
    <div class="grid-2">
        <div class="field"><label for="t-who">Responsabil</label><select class="select" id="t-who" name="assignee_id">@foreach ($users as $u)<option value="{{ $u->id }}" @selected(old('assignee_id', auth()->id()) == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
        <div class="field"><label for="t-due">Termen</label><input class="input" type="datetime-local" id="t-due" name="due_at" value="{{ old('due_at') }}"></div>
        <div class="field"><label for="t-prio">Prioritate</label><select class="select" id="t-prio" name="priority">@foreach (\App\Models\Crm\Concerns::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected(old('priority', 'normala') === $k)>{{ $l }}</option>@endforeach</select></div>
    </div>
    <button class="btn btn--line" type="submit">Adaugă sarcina</button>
</form>
@endif
@endsection

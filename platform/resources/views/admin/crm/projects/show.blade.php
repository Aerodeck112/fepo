@extends('admin.layout')
@section('title', $p->title)
@section('content')
@php use App\Models\Crm\CrmProject; $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.projects.index') }}">Proiecte</a></p><h1>{{ $p->title }}</h1><p>{{ $p->company?->name }}</p></div>
<span class="tag {{ $p->status === 'activ' ? 'tag--info' : ($p->status === 'finalizat' ? 'tag--ok' : '') }}" style="font-size:1rem">{{ $p->statusLabel() }}</span></div>
<div class="crm-cols">
<div>
    <div class="panel"><h2>Detalii</h2><dl class="kv">
        <dt>Companie</dt><dd>@if ($p->company)<a href="{{ route('admin.crm.companies.show', $p->company) }}">{{ $p->company->name }}</a>@else — @endif</dd>
        <dt>Oportunitate</dt><dd>@if ($p->opportunity)<a href="{{ route('admin.crm.opportunities.show', $p->opportunity) }}">{{ $p->opportunity->title }}</a>@else — @endif</dd>
        <dt>Început</dt><dd>{{ $p->start_date?->format('d.m.Y') ?? '—' }}</dd>
        <dt>Sfârșit</dt><dd>{{ $p->end_date?->format('d.m.Y') ?? '—' }}</dd>
        <dt>Note</dt><dd class="pre">{{ $p->notes ?: '—' }}</dd>
    </dl></div>
    @include('admin.crm.partials.activities', ['subject' => $p])
</div>
<div>
    @if ($canManage)
    <form class="panel" method="post" action="{{ route('admin.crm.projects.update', $p) }}">@csrf @method('PUT')
        <h2>Gestionare</h2>
        <div class="field"><label for="title">Titlu</label><input class="input" id="title" name="title" value="{{ old('title', $p->title) }}" required maxlength="255"></div>
        <div class="field"><label for="status">Stare</label><select class="select" id="status" name="status">@foreach (CrmProject::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $p->status) === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="grid-2">
            <div class="field"><label for="start_date">Început</label><input class="input" type="date" id="start_date" name="start_date" value="{{ old('start_date', $p->start_date?->format('Y-m-d')) }}"></div>
            <div class="field"><label for="end_date">Sfârșit</label><input class="input" type="date" id="end_date" name="end_date" value="{{ old('end_date', $p->end_date?->format('Y-m-d')) }}"></div>
        </div>
        <div class="field"><label for="notes">Note</label><textarea class="textarea" id="notes" name="notes" rows="4" maxlength="10000">{{ old('notes', $p->notes) }}</textarea></div>
        <button class="btn" type="submit">Salvează</button>
    </form>
    @endif
    @include('admin.crm.partials.tasks', ['subject' => $p])
    @include('admin.crm.partials.attachments', ['subject' => $p])
</div>
</div>
@endsection

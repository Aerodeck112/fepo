@extends('admin.layout')
@section('title', 'Pipeline')
@section('content')
@php use App\Models\Crm\CrmOpportunity; $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><h1>Pipeline</h1><p>@if ($canManage)Trageți un card în altă coloană sau folosiți lista „Mută în” de pe card.@else Vizualizare a oportunităților pe etape.@endif</p></div>
<div class="btn-row"><a class="btn btn--line" href="{{ route('admin.crm.opportunities.index') }}">Vezi ca listă</a>@if ($canManage)<a class="btn" href="{{ route('admin.crm.opportunities.create') }}">Oportunitate nouă</a>@endif</div></div>
<form class="filters" method="get">
    <div class="field"><label for="q">Caută</label><input class="input" id="q" name="q" value="{{ request('q') }}" placeholder="titlu, companie"></div>
    <div class="field"><label for="as">Responsabil</label><select class="select" id="as" name="assignee"><option value="">Oricine</option><option value="me" @selected(request('assignee') === 'me')>Doar ale mele</option><option value="none" @selected(request('assignee') === 'none')>Nealocate</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(request('assignee') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="field"><label for="pr">Prioritate</label><select class="select" id="pr" name="priority"><option value="">Toate</option>@foreach (\App\Models\Crm\Concerns::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected(request('priority') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<p class="sr-only" role="status" aria-live="polite" data-kanban-status></p>
<div class="kanban" data-kanban @if ($canManage) data-kanban-editable @endif tabindex="0" role="region" aria-label="Pipeline: 11 etape, derulați orizontal">
    @foreach ($columns as $key => $col)
    <section class="kanban__col kanban__col--{{ $key }}" data-stage="{{ $key }}" data-label="{{ $col['label'] }}" aria-labelledby="col-{{ $key }}">
        <header class="kanban__head"><h2 id="col-{{ $key }}">{{ $col['label'] }}</h2><span class="badge" data-count>{{ $col['total'] }}</span></header>
        <div class="kanban__list" data-list>
            @foreach ($col['items'] as $o)
            <article class="kcard kcard--{{ $o->priority }} {{ $o->isOverdue() ? 'kcard--late' : '' }}" data-card data-id="{{ $o->id }}" data-url="{{ route('admin.crm.opportunities.stage', $o) }}" @if ($canManage) draggable="true" @endif>
                <h3><a href="{{ route('admin.crm.opportunities.show', $o) }}" draggable="false">{{ $o->title }}</a></h3>
                <p class="small">{{ $o->company?->name ?? $o->contact?->name ?? '—' }}</p>
                <p class="kcard__meta small muted">
                    <span>{{ $o->assignee?->name ?? 'Nealocată' }}</span>
                    @if ($o->priority !== 'normala')<span class="tag {{ in_array($o->priority, ['ridicata', 'urgenta'], true) ? 'tag--warn' : '' }}">{{ $o->priorityLabel() }}</span>@endif
                    @if ($o->due_date)<span class="{{ $o->isOverdue() ? 'tag tag--err' : '' }}">termen {{ $o->due_date->format('d.m.Y') }}</span>@endif
                    @if ($o->estimated_value !== null)<span>{{ CrmOpportunity::money($o->estimated_value, $o->currency) }}</span>@endif
                </p>
                @if ($canManage)
                <form class="kcard__move" method="post" action="{{ route('admin.crm.opportunities.stage', $o) }}">@csrf
                    <label class="sr-only" for="mv-{{ $o->id }}">Mută „{{ $o->title }}” în etapa</label>
                    <select class="select" id="mv-{{ $o->id }}" name="stage">@foreach (CrmOpportunity::STAGES as $k => $l)<option value="{{ $k }}" @selected($k === $o->stage)>{{ $l }}</option>@endforeach</select>
                    <button class="btn btn--line btn--sm" type="submit">Mută</button>
                </form>
                @endif
            </article>
            @endforeach
        </div>
        @if ($col['total'] > $col['items']->count())<p class="small muted kanban__more">Sunt afișate ultimele {{ $col['items']->count() }} din {{ $col['total'] }}. <a href="{{ route('admin.crm.opportunities.index', ['stage' => $key]) }}">Vezi toate</a></p>@endif
    </section>
    @endforeach
</div>
@endsection

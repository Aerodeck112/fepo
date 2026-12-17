@extends('admin.layout')
@section('title', 'Panou CRM')
@section('content')
@php use App\Models\Crm\CrmOpportunity; $max = max(1, (int) $counts->max()); @endphp
<div class="page-title"><div><h1>Panou CRM</h1><p>Cereri, oportunități și sarcini la zi</p></div>
<div class="btn-row"><a class="btn" href="{{ route('admin.crm.opportunities.board') }}">Deschide pipeline-ul</a>@if (auth()->user()->can_('crm.manage'))<a class="btn btn--line" href="{{ route('admin.crm.leads.create') }}">Lead nou</a>@endif</div></div>
<dl class="grid" style="margin:0 0 1.5rem">
    <div class="stat"><dt>Oportunități deschise</dt><dd>{{ $openTotal }}</dd></div>
    <div class="stat"><dt>Lead-uri noi, neprelucrate</dt><dd>{{ $newLeadsCount }}</dd></div>
    <div class="stat"><dt>Lead-uri în ultimele 7 zile</dt><dd>{{ $leadsWeek }}</dd></div>
    <div class="stat"><dt>Oportunități fără responsabil</dt><dd>{{ $unassigned }}</dd></div>
    <div class="stat"><dt>Proiecte active</dt><dd>{{ $activeProjects }}</dd></div>
</dl>
<div class="panel"><h2>Oportunități pe etape</h2>
    <table class="bars"><caption class="sr-only">Numărul de oportunități în fiecare etapă a pipeline-ului</caption><tbody>
    @foreach (CrmOpportunity::STAGES as $k => $l)
        @php $n = (int) ($counts[$k] ?? 0); @endphp
        <tr><th scope="row"><a href="{{ route('admin.crm.opportunities.index', ['stage' => $k]) }}">{{ $l }}</a></th>
            <td class="bars__bar"><svg viewBox="0 0 100 10" preserveAspectRatio="none" role="presentation" focusable="false"><rect class="stage-fill stage-fill--{{ $k }}" x="0" y="0" height="10" width="{{ round($n * 100 / $max, 2) }}"/></svg></td>
            <td class="num">{{ $n }}</td></tr>
    @endforeach
    </tbody></table>
</div>
<div class="grid">
    <div class="panel"><h2>Lead-uri noi</h2>
        @forelse ($newLeads as $l)
            <p class="row-line"><a href="{{ route('admin.crm.leads.show', $l) }}"><strong>{{ $l->company?->name ?? $l->contact?->name ?? 'Lead #'.$l->id }}</strong></a> <span class="tag">{{ $l->kindLabel() }}</span> <span class="small muted">{{ $l->source }} · {{ $l->created_at->format('d.m.Y H:i') }}</span></p>
        @empty<p class="muted">Niciun lead nou.</p>@endforelse
        <p class="small"><a href="{{ route('admin.crm.leads.index', ['status' => 'nou']) }}">Toate lead-urile noi</a></p>
    </div>
    <div class="panel"><h2>Sarcinile mele (7 zile)</h2>
        @forelse ($myTasks as $t)
            <p class="row-line">@if ($t->subject)<a href="{{ $t->subject->crmUrl() }}#sarcini"><strong>{{ $t->title }}</strong></a>@else<strong>{{ $t->title }}</strong>@endif
                <span class="small muted">{{ $t->due_at?->format('d.m.Y H:i') ?? 'fără termen' }}</span> @if ($t->isOverdue())<span class="tag tag--err">întârziată</span>@endif</p>
        @empty<p class="muted">Nicio sarcină scadentă.</p>@endforelse
        <p class="small"><a href="{{ route('admin.crm.tasks.index') }}">Toate sarcinile mele</a></p>
    </div>
    <div class="panel {{ $overdueTasks->isNotEmpty() || $overdueOpps->isNotEmpty() ? 'panel--err' : '' }}"><h2>Întârzieri</h2>
        @if ($overdueTasks->isEmpty() && $overdueOpps->isEmpty())<p class="muted">Nimic întârziat.</p>@endif
        @foreach ($overdueOpps as $o)
            <p class="row-line"><a href="{{ route('admin.crm.opportunities.show', $o) }}"><strong>{{ $o->title }}</strong></a> <span class="small muted">termen {{ $o->due_date->format('d.m.Y') }} · {{ $o->assignee?->name ?? 'nealocată' }}</span></p>
        @endforeach
        @foreach ($overdueTasks as $t)
            <p class="row-line">@if ($t->subject)<a href="{{ $t->subject->crmUrl() }}#sarcini">{{ $t->title }}</a>@else{{ $t->title }}@endif <span class="small muted">sarcină, termen {{ $t->due_at->format('d.m.Y H:i') }} · {{ $t->assignee?->name ?? 'nealocată' }}</span></p>
        @endforeach
    </div>
</div>
<div class="panel"><h2>Activitate recentă</h2>
    @forelse ($activity as $a)
        <p class="row-line"><span class="tag">{{ $a->typeLabel() }}</span> @if ($a->subject)<a href="{{ $a->subject->crmUrl() }}">{{ $a->subject->crmLabel() }}</a>@endif
            <span class="small">{{ \Illuminate\Support\Str::limit($a->body, 140) }}</span> <span class="small muted">{{ $a->happened_at?->format('d.m.Y H:i') }}{{ $a->user ? ' · '.$a->user->name : '' }}</span></p>
    @empty<p class="muted">Nicio activitate încă.</p>@endforelse
</div>
@endsection

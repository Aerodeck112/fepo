@extends('admin.layout')
@section('title', $company->name)
@section('content')
@php $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.companies.index') }}">Companii</a></p><h1>{{ $company->name }}</h1><p>{{ $company->country ?: '' }}{{ $company->city ? ' · '.$company->city : '' }}</p></div>
@if ($canManage)<div class="btn-row"><a class="btn btn--line" href="{{ route('admin.crm.companies.edit', $company) }}">Editează</a><a class="btn" href="{{ route('admin.crm.opportunities.create', ['company' => $company->id]) }}">Oportunitate nouă</a></div>@endif</div>
<div class="crm-cols">
<div>
    <div class="panel"><h2>Date companie</h2><dl class="kv">
        <dt>CUI / cod TVA</dt><dd>{{ $company->vat ?: '—' }}</dd>
        <dt>Țară</dt><dd>{{ $company->country ?: '—' }}</dd>
        <dt>Localitate</dt><dd>{{ $company->city ?: '—' }}</dd>
        <dt>Site web</dt><dd>{{ $company->website ?: ($company->domain ?: '—') }}</dd>
        <dt>Telefon</dt><dd>@if ($company->phone)<a href="{{ tel_href($company->phone) }}">{{ $company->phone }}</a>@else — @endif</dd>
        <dt>Responsabil de cont</dt><dd>{{ $company->owner?->name ?? '—' }}</dd>
        <dt>Note</dt><dd class="pre">{{ $company->notes ?: '—' }}</dd>
    </dl></div>
    <div class="panel"><h2>Oportunități</h2>@include('admin.crm.partials.opp-table', ['rows' => $opportunities])</div>
    <div class="panel"><h2>Proiecte</h2>
        @forelse ($company->projects as $p)<p class="row-line"><a href="{{ route('admin.crm.projects.show', $p) }}"><strong>{{ $p->title }}</strong></a> <span class="tag">{{ $p->statusLabel() }}</span></p>@empty<p class="muted">Niciun proiect.</p>@endforelse
    </div>
    <div class="panel"><h2>Lead-uri</h2>
        @forelse ($leads as $l)<p class="row-line"><a href="{{ route('admin.crm.leads.show', $l) }}">{{ $l->kindLabel() }} – {{ $l->created_at->format('d.m.Y') }}</a> <span class="tag">{{ $l->statusLabel() }}</span> <span class="small muted">{{ $l->source }}{{ $l->contact ? ' · '.$l->contact->name : '' }}</span></p>@empty<p class="muted">Niciun lead.</p>@endforelse
    </div>
    @include('admin.crm.partials.activities', ['subject' => $company])
</div>
<div>
    <div class="panel"><h2>Contacte</h2>
        @forelse ($company->contacts as $c)<p class="row-line"><a href="{{ route('admin.crm.contacts.show', $c) }}"><strong>{{ $c->name }}</strong></a>@if ($c->position) <span class="small muted">{{ $c->position }}</span>@endif<br><span class="small">{{ $c->email }}{{ $c->email && $c->phone ? ' · ' : '' }}{{ $c->phone }}</span></p>@empty<p class="muted">Niciun contact.</p>@endforelse
        @if ($canManage)<p><a class="btn btn--line btn--sm" href="{{ route('admin.crm.contacts.create', ['company' => $company->id]) }}">Contact nou</a></p>@endif
    </div>
    @include('admin.crm.partials.tasks', ['subject' => $company])
    @include('admin.crm.partials.attachments', ['subject' => $company])
    @if ($canManage)
    <form class="panel panel--err" method="post" action="{{ route('admin.crm.companies.destroy', $company) }}" data-confirm="Ștergeți definitiv compania „{{ $company->name }}”, cu notele și fișierele ei?">@csrf @method('DELETE')
        <h2>Ștergere</h2><p class="small">Șterge compania cu notele, sarcinile și atașamentele ei (de ex. la cererea clientului, GDPR). Contactele, lead-urile și oportunitățile rămân, fără companie. Pentru dubluri folosiți „Duplicate”.</p><button class="btn btn--danger btn--sm" type="submit">Șterge compania</button>
    </form>
    @endif
</div>
</div>
@endsection

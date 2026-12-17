@extends('admin.layout')
@section('title', $contact->name)
@section('content')
@php $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.contacts.index') }}">Contacte</a></p><h1>{{ $contact->name }}</h1><p>{{ $contact->position }}{{ $contact->position && $contact->company ? ' · ' : '' }}{{ $contact->company?->name }}</p></div>
@if ($canManage)<a class="btn btn--line" href="{{ route('admin.crm.contacts.edit', $contact) }}">Editează</a>@endif</div>
<div class="crm-cols">
<div>
    <div class="panel"><h2>Date de contact</h2><dl class="kv">
        <dt>Companie</dt><dd>@if ($contact->company)<a href="{{ route('admin.crm.companies.show', $contact->company) }}">{{ $contact->company->name }}</a>@else — @endif</dd>
        <dt>Funcție</dt><dd>{{ $contact->position ?: '—' }}</dd>
        <dt>Email</dt><dd>@if ($contact->email)<a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>@else — @endif</dd>
        <dt>Telefon</dt><dd>@if ($contact->phone)<a href="{{ tel_href($contact->phone) }}">{{ $contact->phone }}</a>@else — @endif</dd>
        <dt>Note</dt><dd class="pre">{{ $contact->notes ?: '—' }}</dd>
    </dl></div>
    <div class="panel"><h2>Oportunități</h2>@include('admin.crm.partials.opp-table', ['rows' => $opportunities])</div>
    <div class="panel"><h2>Lead-uri</h2>
        @forelse ($leads as $l)<p class="row-line"><a href="{{ route('admin.crm.leads.show', $l) }}">{{ $l->kindLabel() }} – {{ $l->created_at->format('d.m.Y') }}</a> <span class="tag">{{ $l->statusLabel() }}</span> <span class="small muted">{{ $l->source }}</span></p>@empty<p class="muted">Niciun lead.</p>@endforelse
    </div>
    @include('admin.crm.partials.activities', ['subject' => $contact])
</div>
<div>
    @include('admin.crm.partials.tasks', ['subject' => $contact])
    @include('admin.crm.partials.attachments', ['subject' => $contact])
    @if ($canManage)
    <form class="panel panel--err" method="post" action="{{ route('admin.crm.contacts.destroy', $contact) }}" data-confirm="Ștergeți definitiv contactul „{{ $contact->name }}”?">@csrf @method('DELETE')
        <h2>Ștergere</h2><p class="small">Șterge contactul cu notele, sarcinile și atașamentele lui (de ex. la cererea persoanei, GDPR). Lead-urile și oportunitățile rămân, fără contact.</p><button class="btn btn--danger btn--sm" type="submit">Șterge contactul</button>
    </form>
    @endif
</div>
</div>
@endsection

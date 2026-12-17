@extends('admin.layout')
@section('title', $lead->crmLabel())
@section('content')
@php $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.leads.index') }}">Lead-uri</a></p><h1>{{ $lead->company?->name ?? $lead->contact?->name ?? 'Lead #'.$lead->id }}</h1><p>{{ $lead->kindLabel() }}, primit {{ $lead->created_at->format('d.m.Y H:i') }}</p></div>
<span class="tag {{ ['nou' => 'tag--info', 'calificat' => 'tag--warn', 'convertit' => 'tag--ok'][$lead->status] ?? '' }}" style="font-size:1rem">{{ $lead->statusLabel() }}</span></div>
<div class="crm-cols">
<div>
    <div class="panel"><h2>Cine</h2><dl class="kv">
        <dt>Companie</dt><dd>@if ($lead->company)<a href="{{ route('admin.crm.companies.show', $lead->company) }}">{{ $lead->company->name }}</a>@else — @endif</dd>
        <dt>Contact</dt><dd>@if ($lead->contact)<a href="{{ route('admin.crm.contacts.show', $lead->contact) }}">{{ $lead->contact->name }}</a>@else — @endif</dd>
        <dt>Email</dt><dd>@if ($lead->contact?->email)<a href="mailto:{{ $lead->contact->email }}">{{ $lead->contact->email }}</a>@else — @endif</dd>
        <dt>Telefon</dt><dd>@if ($lead->contact?->phone)<a href="{{ tel_href($lead->contact->phone) }}">{{ $lead->contact->phone }}</a>@else — @endif</dd>
        <dt>Limba formularului</dt><dd>{{ $lead->locale ? strtoupper($lead->locale) : '—' }}</dd>
    </dl></div>
    <div class="panel"><h2>Sursă și campanie</h2><dl class="kv">
        <dt>Sursă</dt><dd>{{ $lead->source }}</dd>
        <dt>Detalii sursă</dt><dd>{{ $lead->source_detail ?: '—' }}</dd>
        <dt>utm_source</dt><dd>{{ $lead->utm_source ?: '—' }}</dd>
        <dt>utm_medium</dt><dd>{{ $lead->utm_medium ?: '—' }}</dd>
        <dt>utm_campaign</dt><dd>{{ $lead->utm_campaign ?: '—' }}</dd>
        <dt>utm_term</dt><dd>{{ $lead->utm_term ?: '—' }}</dd>
        <dt>utm_content</dt><dd>{{ $lead->utm_content ?: '—' }}</dd>
        <dt>Pagina de intrare</dt><dd>{{ $lead->landing_page ?: '—' }}</dd>
        <dt>Site-ul de proveniență</dt><dd>{{ $lead->referrer_host ?: '—' }}</dd>
    </dl></div>
    @include('admin.crm.partials.activities', ['subject' => $lead])
</div>
<div>
    @if ($lead->quote && auth()->user()->can_('quotes.view'))
    <div class="panel"><h2>Cererea din site</h2><p><a href="{{ route('admin.quotes.show', $lead->quote) }}"><strong>{{ $lead->quote->reference }}</strong></a> <span class="tag">{{ $lead->quote->statusLabel() }}</span></p></div>
    @endif
    <div class="panel"><h2>Oportunități</h2>
        @forelse ($lead->opportunities as $o)<p class="row-line"><a href="{{ route('admin.crm.opportunities.show', $o) }}"><strong>{{ $o->title }}</strong></a> <span class="tag stage stage--{{ $o->stage }}">{{ $o->stageLabel() }}</span></p>@empty<p class="muted small">Nicio oportunitate încă.</p>@endforelse
        @if ($canManage && $lead->opportunities->isEmpty())
        <form method="post" action="{{ route('admin.crm.leads.convert', $lead) }}" style="margin-top:.75rem">@csrf
            <div class="field"><label for="conv-title">Titlul oportunității (opțional)</label><input class="input" id="conv-title" name="title" maxlength="255" placeholder="{{ $lead->company?->name ?? $lead->contact?->name }}"></div>
            <div class="field"><label for="conv-who">Responsabil</label><select class="select" id="conv-who" name="assignee_id">@foreach ($users as $u)<option value="{{ $u->id }}" @selected($u->id === auth()->id())>{{ $u->name }}</option>@endforeach</select></div>
            <button class="btn" type="submit">Convertește în oportunitate</button>
        </form>
        @endif
    </div>
    @if ($canManage && $lead->status !== 'convertit')
    <form class="panel" method="post" action="{{ route('admin.crm.leads.status', $lead) }}">@csrf
        <h2>Calificare</h2>
        <div class="field"><label for="lead-status">Stare</label><select class="select" id="lead-status" name="status">@foreach (['nou' => 'Nou', 'calificat' => 'Calificat', 'descalificat' => 'Descalificat'] as $k => $l)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="lead-reason">Motiv (opțional)</label><input class="input" id="lead-reason" name="reason" maxlength="500" placeholder="ex. în afara domeniului, spam, cantitate prea mică"></div>
        <button class="btn btn--line" type="submit">Salvează starea</button>
    </form>
    @endif
    @include('admin.crm.partials.tasks', ['subject' => $lead])
    @include('admin.crm.partials.attachments', ['subject' => $lead])
    @if ($canManage)
    <form class="panel panel--err" method="post" action="{{ route('admin.crm.leads.destroy', $lead) }}" data-confirm="Ștergeți definitiv lead-ul, notele și fișierele lui?">@csrf @method('DELETE')
        <h2>Ștergere</h2><p class="small">Șterge lead-ul cu notele, sarcinile și atașamentele lui. Compania și contactul rămân.</p><button class="btn btn--danger btn--sm" type="submit">Șterge lead-ul</button>
    </form>
    @endif
</div>
</div>
@endsection

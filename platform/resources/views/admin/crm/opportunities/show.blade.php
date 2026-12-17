@extends('admin.layout')
@section('title', $o->title)
@section('content')
@php use App\Models\Crm\CrmOpportunity; use App\Services\Crm\Reports; $canManage = auth()->user()->can_('crm.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.opportunities.board') }}">Pipeline</a> · <a href="{{ route('admin.crm.opportunities.index') }}">Oportunități</a></p><h1>{{ $o->title }}</h1>
    <p>Creată {{ $o->created_at->format('d.m.Y H:i') }}@if ($o->stage_changed_at) · în etapa curentă din {{ $o->stage_changed_at->format('d.m.Y H:i') }}@endif</p></div>
<span class="tag stage stage--{{ $o->stage }}" style="font-size:1rem">{{ $o->stageLabel() }}</span></div>
<div class="crm-cols">
<div>
    <div class="panel"><h2>Rezumat</h2><dl class="kv">
        <dt>Companie</dt><dd>@if ($o->company)<a href="{{ route('admin.crm.companies.show', $o->company) }}">{{ $o->company->name }}</a>@else — @endif</dd>
        <dt>Contact</dt><dd>@if ($o->contact)<a href="{{ route('admin.crm.contacts.show', $o->contact) }}">{{ $o->contact->name }}</a>@if ($o->contact->email) · <a href="mailto:{{ $o->contact->email }}">{{ $o->contact->email }}</a>@endif @if ($o->contact->phone) · <a href="{{ tel_href($o->contact->phone) }}">{{ $o->contact->phone }}</a>@endif @else — @endif</dd>
        <dt>Lead</dt><dd>@if ($o->lead)<a href="{{ route('admin.crm.leads.show', $o->lead) }}">Lead #{{ $o->lead->id }}</a> <span class="small muted">({{ $o->lead->source }})</span>@else — @endif</dd>
        <dt>Responsabil</dt><dd>{{ $o->assignee?->name ?? 'Nealocată' }}</dd>
        <dt>Prioritate</dt><dd>{{ $o->priorityLabel() }}</dd>
        <dt>Termen intern</dt><dd>@if ($o->due_date){{ $o->due_date->format('d.m.Y') }} @if ($o->isOverdue())<span class="tag tag--err">depășit</span>@endif @else — @endif</dd>
        <dt>Serviciu solicitat</dt><dd>{{ \App\Models\QuoteRequest::PROCESSES[$o->service_key] ?? ($o->service_key ?: '—') }}</dd>
        <dt>Țară</dt><dd>{{ $o->country ?: '—' }}</dd>
        <dt>Valoare estimată</dt><dd>{{ CrmOpportunity::money($o->estimated_value, $o->currency) }}</dd>
        <dt>Valoare ofertată</dt><dd>{{ CrmOpportunity::money($o->offered_value, $o->currency) }}</dd>
        <dt>Valoare acceptată</dt><dd>{{ CrmOpportunity::money($o->accepted_value, $o->currency) }}</dd>
        <dt>Primul răspuns</dt><dd>@if ($o->first_response_at){{ $o->first_response_at->format('d.m.Y H:i') }} <span class="small muted">(după {{ Reports::duration($o->created_at->diffInMinutes($o->first_response_at)) }})</span>@else <span class="tag tag--warn">încă neconsemnat</span>@endif</dd>
        @if ($o->stage === 'pierdut')<dt>Motivul pierderii</dt><dd>{{ $o->lost_reason ?: '—' }}</dd>@endif
        @if ($o->closed_at)<dt>Închisă la</dt><dd>{{ $o->closed_at->format('d.m.Y H:i') }}</dd>@endif
    </dl></div>
    @if ($o->quote_request_id)
    <div class="panel"><h2>Cererea din site și fișierele tehnice</h2>
        @if ($quote)
            <p><a href="{{ route('admin.quotes.show', $quote) }}"><strong>{{ $quote->reference }}</strong></a> <span class="tag">{{ $quote->statusLabel() }}</span> <span class="small muted">primită {{ $quote->created_at->format('d.m.Y H:i') }}</span></p>
            @if ($quote->description)<p class="pre small">{{ \Illuminate\Support\Str::limit($quote->description, 600) }}</p>@endif
            @if ($quote->files->isEmpty())<p class="muted small">Cererea nu are fișiere.</p>
            @elseif (auth()->user()->can_('quotes.files'))
                <ul class="files">@foreach ($quote->files as $f)<li><a href="{{ route('admin.quotes.file', [$quote, $f]) }}">{{ $f->original_name }}</a> <span class="small muted">({{ number_format($f->size / 1048576, 2, ',', '') }} MB)</span></li>@endforeach</ul>
            @else<p class="muted small">{{ $quote->files->count() }} fișier(e) tehnic(e). Nu aveți permisiunea de a le descărca.</p>@endif
            @if (auth()->user()->can_('offers.view'))<p class="small">Ofertele se pregătesc și se trimit din pagina cererii.</p>@endif
        @else<p class="muted">Cererea asociată nu este disponibilă pentru contul dumneavoastră.</p>@endif
    </div>
    @endif
    @include('admin.crm.partials.activities', ['subject' => $o])
    <div class="panel"><h2>Istoricul etapelor</h2>
        @if ($history->isEmpty())<p class="muted">Oportunitatea nu a schimbat încă etapa.</p>@else
        <div class="table-wrap"><table class="t"><thead><tr><th>Data</th><th>Schimbare</th><th>Utilizator</th></tr></thead><tbody>
            @foreach ($history as $h)<tr><td class="small">{{ $h->happened_at?->format('d.m.Y H:i') }}</td><td>{{ $h->body }}</td><td class="small">{{ $h->user?->name ?? 'sistem' }}</td></tr>@endforeach
        </tbody></table></div>@endif
    </div>
</div>
<div>
    @if ($canManage)
    <form class="panel panel--ok" method="post" action="{{ route('admin.crm.opportunities.stage', $o) }}">@csrf
        <h2>Etapă</h2>
        <div class="field"><label for="stage">Mută în etapa</label><select class="select" id="stage" name="stage">@foreach (CrmOpportunity::STAGES as $k => $l)<option value="{{ $k }}" @selected($o->stage === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="lost_reason">Motivul pierderii (doar pentru „Pierdut”)</label><input class="input" id="lost_reason" name="lost_reason" maxlength="255" value="{{ old('lost_reason', $o->lost_reason) }}"></div>
        <p class="hint">La „În execuție” se creează automat un proiect.</p>
        <button class="btn" type="submit">Schimbă etapa</button>
    </form>
    <details class="panel crm-details" @if ($errors->any()) open @endif><summary><h2>Editare detalii și valori</h2></summary>
    <form method="post" action="{{ route('admin.crm.opportunities.update', $o) }}">@csrf @method('PUT')
        @include('admin.crm.opportunities._fields')
        <button class="btn" type="submit">Salvează</button>
    </form></details>
    @endif
    <div class="panel"><h2>Proiect</h2>
        @forelse ($o->projects as $p)<p class="row-line"><a href="{{ route('admin.crm.projects.show', $p) }}"><strong>{{ $p->title }}</strong></a> <span class="tag">{{ $p->statusLabel() }}</span></p>@empty<p class="muted small">Niciun proiect încă.</p>@endforelse
        @if ($canManage && $o->projects->isEmpty())
        <form method="post" action="{{ route('admin.crm.projects.store') }}">@csrf<input type="hidden" name="opportunity_id" value="{{ $o->id }}"><input type="hidden" name="title" value="{{ $o->title }}"><button class="btn btn--line btn--sm" type="submit">Creează proiect manual</button></form>
        @endif
    </div>
    @include('admin.crm.partials.tasks', ['subject' => $o])
    @include('admin.crm.partials.attachments', ['subject' => $o])
    @if ($canManage)
    <form class="panel panel--err" method="post" action="{{ route('admin.crm.opportunities.destroy', $o) }}" data-confirm="Ștergeți definitiv oportunitatea, cu notele și fișierele ei?">@csrf @method('DELETE')
        <h2>Ștergere</h2><p class="small">Șterge oportunitatea cu istoricul, sarcinile și atașamentele ei. Cererea din site nu este ștearsă. Pentru o oportunitate ratată folosiți etapa „Pierdut”.</p><button class="btn btn--danger btn--sm" type="submit">Șterge oportunitatea</button>
    </form>
    @endif
</div>
</div>
@endsection

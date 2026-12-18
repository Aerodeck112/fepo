@extends('admin.layout')
@section('title', $q->reference)
@section('content')
@php $canManage = auth()->user()->can_('quotes.manage'); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.quotes.index') }}">Cereri</a></p><h1>{{ $q->reference }}</h1><p>{{ $q->kind === 'contact' ? 'Mesaj din formularul scurt' : 'Cerere de ofertă' }}, primită {{ $q->created_at->format('d.m.Y H:i') }}@if ($q->source === 'asistent_ai'), precompletată cu asistentul AI @endif</p></div>
<span class="tag {{ $q->status === 'nou' ? 'tag--info' : '' }}" style="font-size:1rem">{{ $q->statusLabel() }}</span></div>
<div class="grid" style="grid-template-columns:minmax(0,2fr) minmax(0,1fr)">
<div>
    @php
        $attr = $q->attribution();
        $scanTag = ['clean' => 'tag--ok', 'flagged' => 'tag--err', 'infected' => 'tag--err', 'error' => 'tag--warn', 'not_scanned' => 'tag--warn'];
    @endphp
    <div class="panel"><h2>Companie și contact</h2><dl class="kv">
        <dt>Companie</dt><dd>{{ $q->company ?: '—' }}</dd>
        <dt>CUI / TVA</dt><dd>{{ $q->vat ?: '—' }}</dd>
        <dt>Țara</dt><dd>{{ $q->delivery_country ? country_name($q->delivery_country, 'ro').' ('.$q->delivery_country.')' : '—' }}</dd>
        <dt>Localitate</dt><dd>{{ $q->city ?: '—' }}</dd>
        <dt>Website</dt><dd>@if ($q->website)<a href="{{ safe_url(preg_match('#^https?://#i', $q->website) ? $q->website : 'https://'.$q->website) }}" target="_blank" rel="noopener noreferrer nofollow">{{ $q->website }}</a>@else — @endif</dd>
        <dt>Persoană de contact</dt><dd>{{ $q->name }}</dd>
        <dt>Funcție</dt><dd>{{ $q->position ?: '—' }}</dd>
        <dt>Email</dt><dd><a href="mailto:{{ $q->email }}?subject={{ rawurlencode($q->reference) }}">{{ $q->email }}</a></dd>
        <dt>Telefon</dt><dd>@if ($q->phone)<a href="{{ tel_href($q->phone) }}">{{ $q->phone }}</a>@else — @endif</dd>
        <dt>Acord marketing</dt><dd>{{ $q->marketing_consent ? 'Da' : 'Nu' }}</dd>
        <dt>Politica acceptată</dt><dd>{{ $q->privacy_accepted_at?->format('d.m.Y H:i') }}</dd>
    </dl></div>
    @if ($q->kind === 'contact')
    <div class="panel"><h2>Mesaj</h2><p class="pre">{{ $q->description }}</p></div>
    @else
    <div class="panel"><h2>Proiect și specificații tehnice</h2>
        @if ($q->needs_consulting)<p><span class="tag tag--info">Consultanță tehnică</span> Clientul nu cunoaște toate detaliile și cere consultanță.</p>@endif
        @if ($q->drawing_after_nda)<p><span class="tag tag--warn">NDA</span> Desenele vin după semnarea unui acord de confidențialitate.</p>@endif
        <dl class="kv">
        <dt>Tipul proiectului</dt><dd>{{ $q->projectTypeLabel() ?: '—' }}</dd>
        <dt>Denumirea piesei</dt><dd>{{ $q->part_name ?: '—' }}</dd>
        <dt>Material</dt><dd>{{ $q->material ?: '—' }}</dd>
        <dt>Grosime</dt><dd>{{ $q->thickness ?: '—' }}</dd>
        <dt>Dimensiuni aproximative</dt><dd>{{ $q->dimensions ?: '—' }}</dd>
        <dt>Toleranțe solicitate</dt><dd>{{ $q->tolerances ?: '—' }}</dd>
        <dt>Cantitate estimată</dt><dd>{{ $q->quantity ?: '—' }}</dd>
        <dt>Volum anual</dt><dd>{{ $q->annual_volume ?: '—' }}</dd>
        <dt>Tipul operațiunii</dt><dd>{{ implode(', ', $q->operationLabels()) ?: '—' }}</dd>
        <dt>Tipul ștanței</dt><dd>{{ \App\Models\QuoteRequest::DIE_TYPES[$q->die_type] ?? '—' }}</dd>
        <dt>Specificațiile presei</dt><dd class="pre">{{ $q->press_specs ?: '—' }}</dd>
        <dt>Termen estimat</dt><dd>{{ $q->deadline?->format('d.m.Y') ?: '—' }} {{ $q->deadline_note }}</dd>
        <dt>Cerințe speciale</dt><dd class="pre">{{ $q->special_requirements ?: '—' }}</dd>
        <dt>Descriere</dt><dd class="pre">{{ $q->description ?: '—' }}</dd>
        <dt>Mesaj suplimentar</dt><dd class="pre">{{ $q->message ?: '—' }}</dd>
        @if ($q->process)<dt>Serviciu (rutare)</dt><dd>{{ \App\Models\QuoteRequest::PROCESSES[$q->process] ?? $q->process }}</dd>@endif
    </dl></div>
    @endif
    <div class="panel"><h2>Fișiere ({{ $q->files->count() }})</h2>
        @if ($q->files->isEmpty())<p class="muted">Fără fișiere.</p>@else
            @if (auth()->user()->can_('quotes.files'))
            <p class="small muted">Fișierele se descarcă întotdeauna ca atașament; nu se deschid în browser. Verificați avertismentele înainte de a le deschide.</p>
            <ul>@foreach ($q->files as $f)<li>
                @if ($f->scan_status === 'infected')<strong>{{ $f->original_name }}</strong> (descărcare blocată)@else<a href="{{ route('admin.quotes.file', [$q, $f]) }}">{{ $f->original_name }}</a>@endif
                <span class="small muted">({{ number_format($f->size / 1048576, 2, ',', '') }} MB, {{ $f->mime }}, SHA-256 {{ substr($f->sha256, 0, 12) }}…)</span>
                <span class="tag {{ $scanTag[$f->scan_status] ?? 'tag--warn' }}">{{ \App\Models\QuoteRequest::SCAN_STATUSES[$f->scan_status] ?? 'Neverificat' }}</span>
                @if ($f->scan_note)<br><span class="small" @if (in_array($f->scan_status, ['flagged', 'infected'], true)) style="color:#b3261e;font-weight:600" @endif>{{ $f->scan_note }}</span>@endif
            </li>@endforeach</ul>
            @else<p class="muted">Nu aveți permisiunea de a descărca fișierele.</p>@endif
        @endif
    </div>
    <div class="panel"><h2>Sursa și atribuirea</h2><dl class="kv">
        <dt>Formular</dt><dd>{{ $q->source }}</dd>
        <dt>Limba</dt><dd>{{ strtoupper((string) $q->locale) }}</dd>
        @foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $k)<dt>{{ $k }}</dt><dd>{{ $attr[$k] ?? '—' }}</dd>@endforeach
        <dt>Pagina de intrare</dt><dd>{{ $attr['landing'] ?? '—' }}</dd>
        <dt>Site de proveniență</dt><dd>{{ $attr['referrer'] ?? '— (direct sau necunoscut)' }}</dd>
    </dl></div>
    <div class="panel"><h2>Istoric și note</h2>
        @if ($canManage)
        <form method="post" action="{{ route('admin.quotes.note', $q) }}">@csrf<div class="field"><label for="note">Notă internă</label><textarea class="textarea" id="note" name="body" rows="3" required maxlength="4000"></textarea></div><button class="btn btn--line btn--sm" type="submit">Adaugă nota</button></form>
        @endif
        <ul style="margin-top:1rem">@foreach ($q->events as $ev)<li><span class="small muted">{{ $ev->created_at->format('d.m.Y H:i') }}{{ $ev->user ? ', '.$ev->user->name : '' }}:</span> <span class="pre">{{ $ev->body }}</span></li>@endforeach</ul>
    </div>
</div>
<div>
    @if ($canManage)
    <form class="panel" method="post" action="{{ route('admin.quotes.update', $q) }}">@csrf @method('PUT')
        <h2>Gestionare</h2>
        <div class="field"><label for="status">Stare</label><select class="select" id="status" name="status">@foreach (\App\Models\QuoteRequest::STATUSES as $k => $l)<option value="{{ $k }}" @selected($q->status === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="assignee">Responsabil</label><select class="select" id="assignee" name="assignee_id"><option value="">Nealocat</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected($q->assignee_id === $u->id)>{{ $u->name }}</option>@endforeach</select></div>
        <button class="btn" type="submit">Salvează</button>
    </form>
    @endif
    @if (config('fepo.modules.offers') && $q->kind !== 'contact' && auth()->user()->can_('offers.view'))
    <div class="panel"><h2>Oferte</h2>
        @forelse ($q->offers as $o)<p class="small" style="margin:.3rem 0"><a href="{{ route('admin.offers.edit', [$q, $o]) }}"><strong>{{ $o->number() }}</strong></a> – {{ $o->statusLabel() }}</p>@empty<p class="muted small">Nicio ofertă încă.</p>@endforelse
        @if (auth()->user()->can_('offers.edit') && ! $q->offers->contains('status', 'ciorna'))<form method="post" action="{{ route('admin.offers.store', $q) }}" style="margin-top:.5rem">@csrf<button class="btn btn--sm" type="submit">{{ $q->offers->isEmpty() ? 'Pregătește oferta' : 'Revizie nouă' }}</button></form>@endif
    </div>
    @endif
    @if ($canManage && $q->kind !== 'contact')
    @include('admin.offers._clarify', ['q' => $q, 'suggested' => \App\Services\Offers\Clarifications::suggest($q, $q->offers->first())])
    @endif
    <div class="panel"><h2>Emailuri</h2>
        @forelse ($mails as $m)<p class="small" style="margin:.3rem 0">{{ $m->to_email }}: <span class="tag {{ $m->status === 'sent' ? 'tag--ok' : ($m->status === 'failed' ? 'tag--err' : 'tag--warn') }}">{{ ['sent' => 'trimis', 'pending' => 'în așteptare', 'failed' => 'eșuat', 'sending' => 'se trimite'][$m->status] ?? $m->status }}</span></p>@empty<p class="muted small">Niciun email.</p>@endforelse
    </div>
    @if (auth()->user()->isAdmin())
    <form class="panel panel--err" method="post" action="{{ route('admin.quotes.destroy', $q) }}" data-confirm="Ștergeți definitiv cererea și fișierele (de ex. la cererea clientului, GDPR)?">@csrf @method('DELETE')
        <h2>Ștergere (GDPR)</h2><p class="small">Șterge definitiv cererea, notele și fișierele.</p><button class="btn btn--danger btn--sm" type="submit">Șterge definitiv</button>
    </form>
    @endif
</div>
</div>
@endsection

@extends('admin.layout')
@section('title', $c->name)
@section('content')
@php
    $admin = auth()->user()->isAdmin();
    $counts = $messages->countBy('status');
    $editable = ! in_array($c->status, ['oprita', 'incheiata'], true);
@endphp
<div class="page-title"><div><h1>{{ $c->name }}</h1><p>{{ $c->country }} · {{ strtoupper($c->language) }} · expeditor {{ $c->sender_name }} &lt;{{ $c->sender_email }}&gt; · plafon {{ $c->daily_cap }}/zi ·
    <span class="tag {{ $c->status === 'aprobata' ? 'tag--ok' : ($c->status === 'oprita' ? 'tag--err' : '') }}">{{ $c->statusLabel() }}</span>@if ($c->approved_at) aprobată {{ $c->approved_at->format('d.m.Y H:i') }}@endif</p></div>
<div class="btn-row">
    @if ($admin && $c->status === 'ciorna')<form method="post" action="{{ route('admin.campaigns.approve', $c) }}">@csrf<button class="btn" type="submit">Aprobă campania</button></form>@endif
    @if ($c->status === 'aprobata')<form method="post" action="{{ route('admin.campaigns.stop', $c) }}">@csrf<button class="btn btn--danger" type="submit">Oprește campania</button></form>@endif
    <a class="btn btn--line" href="{{ route('admin.prospects.index', ['country' => $c->country]) }}">Adaugă firme din {{ $c->country }}</a>
</div></div>
@include('admin.prospecting._tabs')
<div class="panel">
    <p style="margin-top:0">@foreach (\App\Models\CampaignMessage::STATUSES as $k => $l)@if ($counts[$k] ?? 0)<span class="tag" style="margin-right:.4rem">{{ $l }}: {{ $counts[$k] }}</span>@endif @endforeach</p>
    @if (($counts['aprobat'] ?? 0) && $editable)
    <form method="post" action="{{ route('admin.campaigns.schedule', $c) }}" class="btn-row">@csrf
        <label for="at">Programează mesajele aprobate pentru</label>
        <input class="input" type="datetime-local" id="at" name="at" value="{{ now()->addHour()->format('Y-m-d\TH:i') }}" style="max-width:16rem">
        <button class="btn" type="submit">Programează {{ $counts['aprobat'] }} mesaje</button>
    </form>
    @endif
    <p class="hint">Chiar înainte de fiecare trimitere se verifică din nou: aprobarea campaniei și a mesajului, lista de excludere, regula de contact a țării, intervalul minim pe domeniu și plafonul zilnic. {{ $realSending ? '' : 'Acum totul rulează în simulare.' }}</p>
</div>
@forelse ($messages as $m)
<article class="panel" id="m{{ $m->id }}">
    <header class="btn-row" style="justify-content:space-between">
        <div><strong><a href="{{ route('admin.prospects.show', $m->prospect) }}">{{ $m->prospect->name }}</a></strong> → {{ $m->contact->email }}
            <span class="small muted">({{ \App\Models\ContactRule::TYPES[$m->contact->contact_type] ?? '' }}, limba {{ strtoupper($m->language) }}, {{ $m->drafted_by === 'ai' ? 'redactat cu asistentul AI' : 'redactat din șablon' }})</span></div>
        <span class="tag {{ in_array($m->status, ['trimis', 'simulat'], true) ? 'tag--ok' : ($m->status === 'exclus' || $m->status === 'eroare' ? 'tag--err' : ($m->status === 'aprobat' || $m->status === 'programat' ? 'tag--info' : '')) }}">{{ $m->statusLabel() }}</span>
    </header>
    @if ($m->evidence)<p class="small muted">Dovada folosită: „{{ \Illuminate\Support\Str::limit($m->evidence->excerpt, 200) }}” (<a href="{{ $m->evidence->url }}" rel="noopener noreferrer nofollow" target="_blank">sursa</a>)</p>@endif
    @if ($m->result)<p class="small"><strong>Rezultat:</strong> {{ $m->result }}@if ($m->processed_at), {{ $m->processed_at->format('d.m.Y H:i') }}@endif</p>@endif
    @if ($m->scheduled_at && $m->status === 'programat')<p class="small">Programat pentru {{ $m->scheduled_at->format('d.m.Y H:i') }}</p>@endif
    @if (in_array($m->status, ['ciorna', 'aprobat'], true) && $editable)
    <form method="post" action="{{ route('admin.campaigns.message.update', [$c, $m]) }}">@csrf @method('PUT')
        <div class="field"><label for="s{{ $m->id }}">Subiect</label><input class="input" id="s{{ $m->id }}" name="subject" maxlength="190" value="{{ $m->subject }}"></div>
        <div class="field"><label for="b{{ $m->id }}">Text</label><textarea class="textarea" id="b{{ $m->id }}" name="body" rows="12" maxlength="8000">{{ $m->body }}</textarea><p class="hint">:optout devine linkul personal de dezabonare. Nu îl ștergeți.</p></div>
        <button class="btn btn--line" type="submit">Salvează modificările</button>
    </form>
    @if ($m->status === 'ciorna')<form method="post" action="{{ route('admin.campaigns.message.approve', [$c, $m]) }}" style="margin-top:.6rem">@csrf<button class="btn" type="submit">Aprobă mesajul</button></form>@endif
    @else
    <details><summary>Textul mesajului</summary><p><strong>{{ $m->subject }}</strong></p><div class="pre small">{{ $m->body }}</div></details>
    @endif
</article>
@empty
<div class="panel"><p class="muted">Niciun mesaj. Selectați firme din lista „Firme identificate” și adăugați-le în această campanie.</p></div>
@endforelse
@endsection

@extends('admin.layout')
@section('title', $p->name)
@section('content')
@php
    $ind = config('fepo.prospecting.industries');
    $proc = \App\Models\Prospect::PROCESSES;
@endphp
<div class="page-title"><div><h1>{{ $p->name }}</h1><p><a href="{{ $p->website }}" rel="noopener noreferrer nofollow" target="_blank">{{ $p->website }}</a> · {{ $p->country ?: '—' }} · {{ $ind[$p->industry]['label'] ?? 'industrie neidentificată' }}@if ($p->search) · din căutarea „{{ $p->search->name }}”@endif</p></div>
<a class="btn btn--line" href="{{ route('admin.prospects.index') }}">Înapoi la listă</a></div>
<div class="grid" style="grid-template-columns:minmax(0,3fr) minmax(0,2fr);align-items:start">
<div>
    <section class="panel">
        <h2>Scor: {{ $p->score }} / 100</h2>
        <ul>@foreach ($p->score_reasons ?? [] as $r)<li>{{ $r }}</li>@endforeach</ul>
        @if ($p->weak_reason)<p class="hint">Punct slab: {{ $p->weak_reason }}</p>@endif
    </section>
    <section class="panel">
        <h2>Dovezi observate</h2>
        @foreach ($p->evidence as $e)
        <div style="border-left:3px solid #ccd3d8;padding-left:.8rem;margin-bottom:1rem">
            <p style="margin:0"><span class="tag {{ $e->kind === 'cerere_activa' ? 'tag--warn' : '' }}">{{ $e->kind === 'cerere_activa' ? 'Cerere activă'.($e->published_at ? ', publicată '.$e->published_at->format('d.m.Y') : '') : 'Ipoteză' }}</span>
                @if ($e->process) <span class="small">Proces relevant: {{ $proc[$e->process] ?? $e->process }}</span>@endif</p>
            <p style="margin:.3rem 0">Termen observat: <strong>„{{ $e->title }}”</strong></p>
            <blockquote class="small" style="margin:0">„{{ $e->excerpt }}”</blockquote>
            <p class="small muted" style="margin:.3rem 0 0">Sursa: <a href="{{ $e->url }}" rel="noopener noreferrer nofollow" target="_blank">{{ $e->url }}</a>, observată {{ $e->observed_at->format('d.m.Y H:i') }}</p>
        </div>
        @endforeach
    </section>
    <section class="panel">
        <h2>Contacte publicate</h2>
        <div class="table-wrap"><table class="t">
        <thead><tr><th>Canal</th><th>Tip</th><th>Sursa</th><th>Verificare</th><th></th></tr></thead>
        <tbody>
        @forelse ($p->contacts as $c)
        @php $sup = $c->email ? \App\Models\Suppression::blocks($c->email) : null; @endphp
        <tr>
            <td>@if ($c->email)<strong>{{ $c->email }}</strong>@else<a href="{{ $c->url }}" rel="noopener noreferrer nofollow" target="_blank">{{ $c->channel === 'portal' ? 'Portal furnizori' : 'Formular de contact' }}</a>@endif</td>
            <td class="small">{{ \App\Models\ContactRule::TYPES[$c->contact_type] ?? $c->contact_type }}@if ($c->department) ({{ $c->department }})@endif</td>
            <td class="small"><a href="{{ $c->source_url }}" rel="noopener noreferrer nofollow" target="_blank">{{ \Illuminate\Support\Str::limit($c->source_url, 60) }}</a><br><span class="muted">{{ $c->collected_at->format('d.m.Y') }}</span></td>
            <td class="small">@if ($sup)<span class="tag tag--err">exclus: {{ \App\Models\Suppression::REASONS[$sup->reason] ?? $sup->reason }}</span>@else{{ $c->verification }}@endif</td>
            <td>@if ($c->email && ! $sup)
                <form method="post" action="{{ route('admin.prospects.contact.flag', $c) }}" class="btn-row">@csrf
                    <button class="btn btn--sm btn--line" name="reason" value="opozitie" type="submit">Opoziție</button>
                    <button class="btn btn--sm btn--line" name="reason" value="bounce" type="submit">Bounce</button>
                </form>@endif</td>
        </tr>
        @empty
        <tr><td colspan="5" class="muted">Niciun contact publicat găsit.</td></tr>
        @endforelse
        </tbody></table></div>
    </section>
    <section class="panel">
        <h2>Istoric</h2>
        @forelse ($p->events->sortByDesc('id') as $ev)
        <p class="small" style="margin:0 0 .6rem"><strong>{{ $ev->created_at->format('d.m.Y H:i') }}</strong> · {{ $ev->user?->name ?? 'sistem' }}<br><span class="pre">{{ $ev->body }}</span></p>
        @empty
        <p class="muted">Fără evenimente.</p>
        @endforelse
        @if ($p->messages->count())
        <h3>Mesaje în campanii</h3>
        <ul>@foreach ($p->messages as $m)<li><a href="{{ route('admin.campaigns.show', $m->campaign) }}">{{ $m->campaign->name }}</a>: {{ $m->statusLabel() }}@if ($m->result) ({{ $m->result }})@endif</li>@endforeach</ul>
        @endif
    </section>
</div>
<form class="panel" method="post" action="{{ route('admin.prospects.update', $p) }}">@csrf @method('PUT')
    <h2>Calificare</h2>
    <div class="field"><label for="status">Stare</label><select class="select" id="status" name="status">@foreach (\App\Models\Prospect::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $p->status) === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="owner_id">Responsabil</label><select class="select" id="owner_id" name="owner_id"><option value="">—</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id', $p->owner_id) == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="field"><label for="next_action">Următoarea acțiune</label><input class="input" id="next_action" name="next_action" maxlength="255" value="{{ old('next_action', $p->next_action) }}" placeholder="de ex. sunat departamentul de achiziții"></div>
    <div class="field"><label for="next_action_at">Termen</label><input class="input" type="date" id="next_action_at" name="next_action_at" value="{{ old('next_action_at', $p->next_action_at?->format('Y-m-d')) }}"></div>
    <div class="field"><label for="note">Notă</label><textarea class="textarea" id="note" name="note" maxlength="3000">{{ old('note') }}</textarea></div>
    <button class="btn" type="submit">Salvează</button>
    <p class="hint" style="margin-top:.6rem">„Exclus” scoate firma din toate mesajele încă netrimise.</p>
</form>
</div>
@endsection

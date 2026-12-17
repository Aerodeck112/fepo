@extends('admin.layout')
@section('title', 'Firme identificate')
@section('content')
@php $ind = config('fepo.prospecting.industries'); @endphp
<div class="page-title"><div><h1>Firme identificate</h1><p>Scorul arată cât de bine se potrivește firma cu procesele noastre, cu motivele afișate. O dovadă este o <strong>ipoteză</strong>; „cerere activă” apare doar când firma a publicat explicit, cu dată, că caută furnizori.</p></div></div>
@include('admin.prospecting._tabs')
<form class="filters" method="get">
    <div class="field"><label for="f-q">Caută</label><input class="input" id="f-q" name="q" value="{{ request('q') }}" placeholder="nume sau domeniu"></div>
    <div class="field"><label for="f-st">Stare</label><select class="select" id="f-st" name="status"><option value="">Toate</option>@foreach (\App\Models\Prospect::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="f-c">Țară</label><input class="input" id="f-c" name="country" maxlength="2" value="{{ request('country') }}" style="max-width:6rem"></div>
    <div class="field"><label for="f-i">Industrie</label><select class="select" id="f-i" name="industry"><option value="">Toate</option>@foreach ($ind as $k => $i)<option value="{{ $k }}" @selected(request('industry') === $k)>{{ $i['label'] }}</option>@endforeach</select></div>
    <div class="field"><label for="f-m">Scor minim</label><input class="input" type="number" id="f-m" name="min" min="0" max="100" value="{{ request('min') }}" style="max-width:6rem"></div>
    <label class="check"><input type="checkbox" name="activ" value="1" @checked(request('activ'))> <span>Doar cu cerere activă</span></label>
    <button class="btn btn--line" type="submit">Filtrează</button>
</form>
<form method="post" id="add-form" action="">@csrf</form>
<div class="table-wrap"><table class="t">
<thead><tr><th><span class="sr-only">Selectează</span></th><th>Firma</th><th>Țară</th><th>Industrie</th><th>Scor</th><th>Dovezi / contacte</th><th>Stare</th><th>Responsabil</th></tr></thead>
<tbody>
@forelse ($items as $p)
<tr>
    <td><input type="checkbox" form="add-form" name="prospects[]" value="{{ $p->id }}" aria-label="Selectează {{ $p->name }}"></td>
    <td><a href="{{ route('admin.prospects.show', $p) }}"><strong>{{ $p->name }}</strong></a><br><span class="small muted">{{ $p->domain }}</span></td>
    <td>{{ $p->country ?: '—' }}</td>
    <td class="small">{{ $ind[$p->industry]['label'] ?? '—' }}</td>
    <td class="num"><strong>{{ $p->score }}</strong>@if ($p->weak_reason)<br><span class="small muted">{{ $p->weak_reason }}</span>@endif</td>
    <td class="num">{{ $p->evidence_count }} / {{ $p->contacts_count }}</td>
    <td><span class="tag {{ $p->status === 'calificat' ? 'tag--info' : ($p->status === 'exclus' ? 'tag--err' : ($p->status === 'client' ? 'tag--ok' : '')) }}">{{ $p->statusLabel() }}</span></td>
    <td class="small">{{ $p->owner?->name ?? '—' }}@if ($p->next_action)<br><span class="muted">{{ $p->next_action }}</span>@endif</td>
</tr>
@empty
<tr><td colspan="8" class="muted">Nicio firmă. Porniți o căutare din fila „Căutări”.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}
@if ($items->count() && $campaigns->count())
<div class="panel" style="margin-top:1rem">
    <h2>Adaugă firmele selectate într-o campanie</h2>
    <p class="hint">Pentru fiecare firmă se alege adresa de departament publicată (apoi cea generală) și se redactează o propunere personalizată, pornind de la dovada observată. Mesajele rămân ciorne până le aprobați.</p>
    <div class="btn-row">
        @foreach ($campaigns as $c)<button class="btn btn--line" type="submit" form="add-form" formaction="{{ route('admin.campaigns.add', $c) }}">Adaugă în „{{ $c->name }}” ({{ $c->country }}, {{ strtoupper($c->language) }})</button>@endforeach
    </div>
</div>
@endif
@endsection

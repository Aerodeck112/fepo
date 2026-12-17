@extends('admin.layout')
@section('title', 'Campanii')
@section('content')
<div class="page-title"><div><h1>Campanii de prospectare</h1><p>O campanie are o singură țară și o limbă. Mesajele se redactează din dovezile fiecărei firme, se aprobă unul câte unul, iar campania o aprobă administratorul.</p></div>
<form method="post" action="{{ route('admin.campaigns.run') }}">@csrf<button class="btn btn--line" type="submit">Procesează mesajele scadente acum</button></form></div>
@include('admin.prospecting._tabs')
<div class="grid" style="grid-template-columns:minmax(0,3fr) minmax(0,2fr);align-items:start">
<div class="table-wrap"><table class="t">
<thead><tr><th>Campanie</th><th>Țară / limbă</th><th>Mesaje</th><th>Trimise sau simulate</th><th>Stare</th></tr></thead>
<tbody>
@forelse ($items as $c)
<tr>
    <td><a href="{{ route('admin.campaigns.show', $c) }}"><strong>{{ $c->name }}</strong></a><br><span class="small muted">{{ $c->sender_name }} &lt;{{ $c->sender_email }}&gt;</span></td>
    <td>{{ $c->country }} / {{ strtoupper($c->language) }}</td>
    <td class="num">{{ $c->messages_count }}</td>
    <td class="num">{{ $c->sent_count }}</td>
    <td><span class="tag {{ $c->status === 'aprobata' ? 'tag--ok' : ($c->status === 'oprita' ? 'tag--err' : '') }}">{{ $c->statusLabel() }}</span></td>
</tr>
@empty
<tr><td colspan="5" class="muted">Nicio campanie.</td></tr>
@endforelse
</tbody></table>
{{ $items->links('admin.partials.pagination') }}</div>
<form class="panel" method="post" action="{{ route('admin.campaigns.store') }}">@csrf
    <h2>Campanie nouă</h2>
    <div class="field"><label for="name">Nume</label><input class="input" id="name" name="name" required maxlength="160" value="{{ old('name') }}"></div>
    <div class="grid" style="grid-template-columns:1fr 1fr">
        <div class="field"><label for="country">Țară (cod ISO)</label><input class="input" id="country" name="country" required maxlength="2" value="{{ old('country', 'DE') }}"></div>
        <div class="field"><label for="language">Limba mesajelor</label><select class="select" id="language" name="language">@foreach (\App\Support\Locales::all() as $k => $l)<option value="{{ $k }}" @selected(old('language', 'de') === $k)>{{ is_array($l) ? ($l['name'] ?? $k) : $l }}</option>@endforeach</select></div>
    </div>
    <div class="field"><label for="process">Proces promovat (opțional)</label><select class="select" id="process" name="process"><option value="">Cel din dovada fiecărei firme</option>@foreach (\App\Models\Prospect::PROCESSES as $k => $l)<option value="{{ $k }}" @selected(old('process') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="sender_name">Numele expeditorului</label><input class="input" id="sender_name" name="sender_name" required maxlength="120" value="{{ old('sender_name', auth()->user()->name) }}"></div>
    <div class="field"><label for="sender_email">Adresa pentru răspunsuri</label><input class="input" type="email" id="sender_email" name="sender_email" required maxlength="190" value="{{ old('sender_email', setting('company.email', 'contact@argentometal.ro')) }}"></div>
    <div class="field"><label for="daily_cap">Plafon zilnic de mesaje</label><input class="input" type="number" id="daily_cap" name="daily_cap" min="1" max="500" value="{{ old('daily_cap', 20) }}"></div>
    <button class="btn" type="submit">Creează ciorna</button>
</form>
</div>
@endsection

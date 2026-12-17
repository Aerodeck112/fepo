@extends('admin.layout')
@section('title', 'Căutări de firme')
@section('content')
@php
    use App\Services\Prospecting\Providers;
    $ind = config('fepo.prospecting.industries');
    $proc = \App\Models\Prospect::PROCESSES;
@endphp
<div class="page-title"><div><h1>Căutări de firme</h1><p>Se analizează doar paginile publice ale firmelor, cu respectarea robots.txt și pauze între cereri. O firmă intră în listă doar dacă pagina ei arată o legătură concretă cu procesele noastre.</p></div></div>
@include('admin.prospecting._tabs')
<div class="grid" style="grid-template-columns:minmax(0,3fr) minmax(0,2fr);align-items:start">
<div class="table-wrap"><table class="t">
<thead><tr><th>Căutare</th><th>Țări</th><th>Sursă</th><th>Progres</th><th>Stare</th><th></th></tr></thead>
<tbody>
@forelse ($items as $s)
<tr>
    <td><strong>{{ $s->name }}</strong><br><span class="small muted">{{ $s->created_at->format('d.m.Y H:i') }}</span></td>
    <td>{{ implode(', ', $s->countries ?? []) }}</td>
    <td class="small">{{ Providers::LABELS[$s->provider] ?? $s->provider }}</td>
    <td class="num">{{ $s->processed }} analizate<br><a href="{{ route('admin.prospects.index', ['search' => $s->id]) }}">{{ $s->found }} cu dovezi</a></td>
    <td><span class="tag {{ $s->status === 'gata' ? 'tag--ok' : ($s->status === 'eroare' ? 'tag--err' : 'tag--info') }}">{{ \App\Models\ProspectSearch::STATUSES[$s->status] ?? $s->status }}</span>
        @if ($s->last_error)<br><span class="small muted">{{ \Illuminate\Support\Str::limit($s->last_error, 120) }}</span>@endif</td>
    <td>@if (in_array($s->status, ['in_asteptare', 'ruleaza'], true))
        <div class="btn-row">
        <form method="post" action="{{ route('admin.prospects.searches.run', $s) }}">@csrf<button class="btn btn--sm" type="submit">Rulează un lot</button></form>
        <form method="post" action="{{ route('admin.prospects.searches.stop', $s) }}">@csrf<button class="btn btn--sm btn--line" type="submit">Oprește</button></form>
        </div>@endif</td>
</tr>
@empty
<tr><td colspan="6" class="muted">Nicio căutare încă.</td></tr>
@endforelse
</tbody></table>
{{ $items->links('admin.partials.pagination') }}
</div>

<form class="panel" method="post" action="{{ route('admin.prospects.searches.store') }}">@csrf
    <h2>Căutare nouă</h2>
    <div class="field"><label for="name">Nume intern</label><input class="input" id="name" name="name" required maxlength="160" value="{{ old('name') }}" placeholder="de ex. Furnizori auto DE, Q1"></div>
    <div class="field"><label for="countries">Țări (coduri ISO, separate prin virgulă)</label><input class="input" id="countries" name="countries" required value="{{ old('countries', 'DE') }}" placeholder="DE, AT, HU"><p class="hint">Țara o stabiliți dumneavoastră; ea decide limba mesajului și regula de contact aplicată.</p></div>
    <fieldset class="field"><legend>Industrii</legend>
        @foreach ($ind as $k => $i)<label class="check"><input type="checkbox" name="industries[]" value="{{ $k }}" @checked(in_array($k, old('industries', []), true))> <span>{{ $i['label'] }}</span></label>@endforeach
    </fieldset>
    <fieldset class="field"><legend>Procese vizate</legend>
        @foreach ($proc as $k => $l)<label class="check"><input type="checkbox" name="processes[]" value="{{ $k }}" @checked(in_array($k, old('processes', []), true))> <span>{{ $l }}</span></label>@endforeach
    </fieldset>
    <div class="field"><label for="profile">Profilul clientului căutat</label><textarea class="textarea" id="profile" name="profile" maxlength="1000" placeholder="de ex. producători de subansamble care cumpără piese ștanțate din oțel, serii de zeci de mii">{{ old('profile') }}</textarea></div>
    <div class="field"><label for="provider">Sursa</label><select class="select" id="provider" name="provider">
        @foreach (Providers::LABELS as $k => $l)<option value="{{ $k }}" @selected(old('provider', 'urls') === $k) @disabled(! Providers::configured($k))>{{ $l }}{{ Providers::configured($k) ? '' : ' (neconfigurat)' }}</option>@endforeach
    </select><p class="hint">Căutarea web are nevoie de cheia API, salvată doar pe server (Setări › Prospectare). Fără cheie folosiți lista de site-uri oficiale.</p></div>
    <div class="field"><label for="seed_urls">Site-uri oficiale de analizat (unul pe rând)</label><textarea class="textarea" id="seed_urls" name="seed_urls" maxlength="20000" placeholder="https://www.firma.de">{{ old('seed_urls') }}</textarea></div>
    <div class="field"><label for="max_results">Număr maxim de site-uri</label><input class="input" type="number" id="max_results" name="max_results" min="1" max="200" value="{{ old('max_results', 20) }}"></div>
    <button class="btn" type="submit">Pune în coadă</button>
</form>
</div>
@endsection

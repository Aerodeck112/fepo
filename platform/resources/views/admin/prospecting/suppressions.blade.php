@extends('admin.layout')
@section('title', 'Listă de excludere')
@section('content')
<div class="page-title"><div><h1>Listă de excludere</h1><p>Adresele și domeniile de aici nu mai primesc niciun mesaj. Lista se verifică din nou chiar înainte de fiecare trimitere. Dezabonările din linkul mesajelor ajung aici automat.</p></div></div>
@include('admin.prospecting._tabs')
<div class="grid" style="grid-template-columns:minmax(0,3fr) minmax(0,2fr);align-items:start">
<div><div class="table-wrap"><table class="t">
<thead><tr><th>Adresă sau domeniu</th><th>Motiv</th><th>Notă</th><th>Data</th></tr></thead>
<tbody>
@forelse ($items as $s)
<tr><td><strong>{{ $s->email ?? '@'.$s->domain }}</strong></td><td>{{ \App\Models\Suppression::REASONS[$s->reason] ?? $s->reason }}</td><td class="small">{{ $s->note }}</td><td class="small">{{ $s->created_at->format('d.m.Y H:i') }}</td></tr>
@empty
<tr><td colspan="4" class="muted">Lista este goală.</td></tr>
@endforelse
</tbody></table></div>
{{ $items->links('admin.partials.pagination') }}</div>
<form class="panel" method="post" action="{{ route('admin.prospects.suppressions.store') }}">@csrf
    <h2>Adaugă</h2>
    <div class="field"><label for="value">Email sau domeniu</label><input class="input" id="value" name="value" required maxlength="190" value="{{ old('value') }}" placeholder="einkauf@firma.de sau firma.de"></div>
    <div class="field"><label for="reason">Motiv</label><select class="select" id="reason" name="reason">@foreach (\App\Models\Suppression::REASONS as $k => $l)<option value="{{ $k }}" @selected(old('reason', 'opozitie') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="note">Notă</label><input class="input" id="note" name="note" maxlength="255" value="{{ old('note') }}"></div>
    <button class="btn" type="submit">Exclude</button>
</form>
</div>
@endsection

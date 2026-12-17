@extends('admin.layout')
@section('title', 'Reguli de contact')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="page-title"><div><h1>Reguli de contact pe țară</h1><p>Fără o regulă <strong>activă și revizuită</strong> pentru țara campaniei și tipul de adresă, niciun mesaj nu pleacă. Temeiul se documentează (lege, practică, aviz juridic). Regulile le revizuiește administratorul; nu sunt consultanță juridică.</p></div></div>
@include('admin.prospecting._tabs')
<div class="grid" style="grid-template-columns:minmax(0,3fr) minmax(0,2fr);align-items:start">
<div class="table-wrap"><table class="t">
<thead><tr><th>Țară</th><th>Tip destinatar</th><th>Permis</th><th>Interval minim</th><th>Temei</th><th>Revizuită</th></tr></thead>
<tbody>
@forelse ($items as $r)
<tr>
    <td><strong>{{ $r->country }}</strong></td>
    <td class="small">{{ \App\Models\ContactRule::TYPES[$r->recipient_type] ?? $r->recipient_type }}</td>
    <td>@if (! $r->is_active)<span class="tag">inactivă</span>@elseif ($r->allowed)<span class="tag tag--ok">da</span>@else<span class="tag tag--err">nu</span>@endif</td>
    <td class="num">{{ $r->min_days_between }} zile</td>
    <td class="small pre">{{ $r->basis }}</td>
    <td class="small">{{ $r->reviewed_at?->format('d.m.Y') }}<br>{{ $r->reviewer?->name }}</td>
</tr>
@empty
<tr><td colspan="6" class="muted">Nicio regulă. Până la prima regulă revizuită, campaniile pot rula doar în simulare și orice mesaj va fi exclus la verificare.</td></tr>
@endforelse
</tbody></table></div>
@if ($admin)
<form class="panel" method="post" action="{{ route('admin.prospects.rules.store') }}">@csrf
    <h2>Adaugă sau revizuiește</h2>
    <div class="field"><label for="country">Țară (cod ISO)</label><input class="input" id="country" name="country" required maxlength="2" value="{{ old('country') }}" placeholder="DE"></div>
    <div class="field"><label for="recipient_type">Tip destinatar</label><select class="select" id="recipient_type" name="recipient_type">@foreach (\App\Models\ContactRule::TYPES as $k => $l)<option value="{{ $k }}" @selected(old('recipient_type') === $k)>{{ $l }}</option>@endforeach</select></div>
    <input type="hidden" name="allowed" value="0"><label class="check"><input type="checkbox" name="allowed" value="1" @checked(old('allowed'))> <span>Contactul este permis pentru acest tip</span></label>
    <div class="field"><label for="basis">Temeiul documentat</label><textarea class="textarea" id="basis" name="basis" required minlength="20" maxlength="3000">{{ old('basis') }}</textarea></div>
    <div class="field"><label for="min_days_between">Interval minim între mesaje către același domeniu (zile)</label><input class="input" type="number" id="min_days_between" name="min_days_between" min="1" max="3650" value="{{ old('min_days_between', 180) }}"></div>
    <input type="hidden" name="is_active" value="0"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active'))> <span>Regula este activă</span></label>
    <button class="btn" type="submit" style="margin-top:1rem">Salvează ca revizuită de mine</button>
</form>
@else
<div class="panel"><p>Regulile le adaugă și le revizuiește administratorul.</p></div>
@endif
</div>
@endsection

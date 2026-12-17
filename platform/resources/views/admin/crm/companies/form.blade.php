@extends('admin.layout')
@section('title', $company->exists ? 'Editare companie' : 'Companie nouă')
@section('content')
<div class="page-title"><div><p><a href="{{ route('admin.crm.companies.index') }}">Companii</a></p><h1>{{ $company->exists ? $company->name : 'Companie nouă' }}</h1></div></div>
<form class="panel" method="post" action="{{ $company->exists ? route('admin.crm.companies.update', $company) : route('admin.crm.companies.store') }}" style="max-width:860px">@csrf @if ($company->exists) @method('PUT') @endif
    <div class="field"><label for="name">Denumire</label><input class="input" id="name" name="name" value="{{ old('name', $company->name) }}" required maxlength="255"></div>
    <div class="grid-2">
        <div class="field"><label for="vat">CUI / cod TVA</label><input class="input" id="vat" name="vat" value="{{ old('vat', $company->vat) }}" maxlength="30"><p class="hint">Se salvează fără spații; prefixul RO este opțional.</p></div>
        <div class="field"><label for="country">Țară (cod ISO, 2 litere)</label><input class="input" id="country" name="country" value="{{ old('country', $company->country) }}" maxlength="2" placeholder="RO" style="max-width:6rem"></div>
        <div class="field"><label for="city">Localitate</label><input class="input" id="city" name="city" value="{{ old('city', $company->city) }}" maxlength="255"></div>
        <div class="field"><label for="website">Site web</label><input class="input" id="website" name="website" value="{{ old('website', $company->website) }}" maxlength="190" placeholder="exemplu.ro"></div>
        <div class="field"><label for="phone">Telefon</label><input class="input" id="phone" name="phone" value="{{ old('phone', $company->phone) }}" maxlength="40"></div>
        <div class="field"><label for="owner_id">Responsabil de cont</label><select class="select" id="owner_id" name="owner_id"><option value="">Nealocat</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id', $company->owner_id) == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    </div>
    <div class="field"><label for="notes">Note</label><textarea class="textarea" id="notes" name="notes" rows="5" maxlength="10000">{{ old('notes', $company->notes) }}</textarea></div>
    <div class="btn-row"><button class="btn" type="submit">Salvează</button><a class="btn btn--line" href="{{ $company->exists ? route('admin.crm.companies.show', $company) : route('admin.crm.companies.index') }}">Renunță</a></div>
</form>
@endsection

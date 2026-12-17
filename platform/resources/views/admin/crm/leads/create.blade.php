@extends('admin.layout')
@section('title', 'Lead nou')
@section('content')
<div class="page-title"><div><p><a href="{{ route('admin.crm.leads.index') }}">Lead-uri</a></p><h1>Lead nou</h1><p>Pentru solicitări primite la telefon, pe email, la târguri sau prin recomandare</p></div></div>
<form class="panel" method="post" action="{{ route('admin.crm.leads.store') }}" style="max-width:860px">@csrf
    <h2>Companie</h2>
    <div class="field"><label for="company_id">Companie existentă</label><select class="select" id="company_id" name="company_id"><option value="">— companie nouă sau fără companie —</option>@foreach ($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="grid-2">
        <div class="field"><label for="company_name">Denumire companie nouă</label><input class="input" id="company_name" name="company_name" value="{{ old('company_name') }}" maxlength="255"><p class="hint">Dacă firma există deja (același CUI, domeniu sau denumire), lead-ul se leagă de ea, fără dublură.</p></div>
        <div class="field"><label for="vat">CUI / cod TVA</label><input class="input" id="vat" name="vat" value="{{ old('vat') }}" maxlength="30"></div>
        <div class="field"><label for="website">Site web</label><input class="input" id="website" name="website" value="{{ old('website') }}" maxlength="190" placeholder="exemplu.ro"></div>
        <div class="field"><label for="country">Țară (cod ISO, 2 litere)</label><input class="input" id="country" name="country" value="{{ old('country') }}" maxlength="2" placeholder="RO" style="max-width:6rem"></div>
    </div>
    <h2>Persoană de contact</h2>
    <div class="grid-2">
        <div class="field"><label for="contact_name">Nume</label><input class="input" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required maxlength="255"></div>
        <div class="field"><label for="position">Funcție</label><input class="input" id="position" name="position" value="{{ old('position') }}" maxlength="120"></div>
        <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email') }}" maxlength="190"></div>
        <div class="field"><label for="phone">Telefon</label><input class="input" id="phone" name="phone" value="{{ old('phone') }}" maxlength="40"></div>
    </div>
    <h2>Sursă</h2>
    <div class="grid-2">
        <div class="field"><label for="source">De unde a venit</label><select class="select" id="source" name="source">@foreach (\App\Http\Controllers\Admin\Crm\LeadsController::MANUAL_SOURCES as $k => $l)<option value="{{ $k }}" @selected(old('source') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="field"><label for="source_detail">Detalii sursă (opțional)</label><input class="input" id="source_detail" name="source_detail" value="{{ old('source_detail') }}" maxlength="120" placeholder="ex. numele târgului, cine a recomandat"></div>
    </div>
    <div class="field"><label for="note">Notă (opțional)</label><textarea class="textarea" id="note" name="note" rows="4" maxlength="4000">{{ old('note') }}</textarea></div>
    <div class="btn-row"><button class="btn" type="submit">Salvează lead-ul</button><a class="btn btn--line" href="{{ route('admin.crm.leads.index') }}">Renunță</a></div>
</form>
@endsection

@extends('admin.layout')
@section('title', $contact->exists ? 'Editare contact' : 'Contact nou')
@section('content')
<div class="page-title"><div><p><a href="{{ route('admin.crm.contacts.index') }}">Contacte</a></p><h1>{{ $contact->exists ? $contact->name : 'Contact nou' }}</h1></div></div>
<form class="panel" method="post" action="{{ $contact->exists ? route('admin.crm.contacts.update', $contact) : route('admin.crm.contacts.store') }}" style="max-width:860px">@csrf @if ($contact->exists) @method('PUT') @endif
    <div class="grid-2">
        <div class="field"><label for="name">Nume</label><input class="input" id="name" name="name" value="{{ old('name', $contact->name) }}" required maxlength="255"></div>
        <div class="field"><label for="company_id">Companie</label><select class="select" id="company_id" name="company_id"><option value="">Fără companie</option>@foreach ($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id', $contact->company_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="field"><label for="position">Funcție</label><input class="input" id="position" name="position" value="{{ old('position', $contact->position) }}" maxlength="120"></div>
        <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email', $contact->email) }}" maxlength="190"></div>
        <div class="field"><label for="phone">Telefon</label><input class="input" id="phone" name="phone" value="{{ old('phone', $contact->phone) }}" maxlength="40"></div>
    </div>
    <div class="field"><label for="notes">Note</label><textarea class="textarea" id="notes" name="notes" rows="5" maxlength="10000">{{ old('notes', $contact->notes) }}</textarea></div>
    <div class="btn-row"><button class="btn" type="submit">Salvează</button><a class="btn btn--line" href="{{ $contact->exists ? route('admin.crm.contacts.show', $contact) : route('admin.crm.contacts.index') }}">Renunță</a></div>
</form>
@endsection

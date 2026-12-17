@extends('admin.layout')
@section('title', 'Duplicate')
@section('content')
<div class="page-title"><div><h1>Duplicate probabile</h1><p>Înregistrări care par să descrie aceeași companie sau aceeași persoană. Nimic nu se unifică automat.</p></div></div>
@foreach ([['company', 'Companii', $companies, 'admin.crm.companies.show'], ['contact', 'Contacte', $contacts, 'admin.crm.contacts.show']] as [$type, $heading, $groups, $route])
<h2>{{ $heading }}</h2>
@forelse ($groups as $i => $g)
<form class="panel" method="post" action="{{ route('admin.crm.duplicates.merge') }}" data-confirm="Unificarea nu poate fi anulată. Continuați?">@csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <h3>{{ $g['reason'] }}: {{ $g['value'] }}</h3>
    <div class="table-wrap"><table class="t">
        <thead><tr><th>Păstrează</th><th>Elimină</th><th>Înregistrare</th><th>Detalii</th><th>Creată</th></tr></thead>
        <tbody>
        @foreach ($g['items'] as $j => $item)
        <tr>
            <td><input type="radio" name="keep_id" value="{{ $item->id }}" id="{{ $type }}-{{ $i }}-k-{{ $item->id }}" @checked($j === 0) required><label class="sr-only" for="{{ $type }}-{{ $i }}-k-{{ $item->id }}">Păstrează {{ $item->name }} (#{{ $item->id }})</label></td>
            <td><input type="radio" name="drop_id" value="{{ $item->id }}" id="{{ $type }}-{{ $i }}-d-{{ $item->id }}" @checked($j === 1) required><label class="sr-only" for="{{ $type }}-{{ $i }}-d-{{ $item->id }}">Elimină {{ $item->name }} (#{{ $item->id }})</label></td>
            <td><a href="{{ route($route, $item) }}"><strong>{{ $item->name }}</strong></a> <span class="small muted">#{{ $item->id }}</span></td>
            <td class="small">@if ($type === 'company')CUI {{ $item->vat ?: '—' }} · {{ $item->domain ?: 'fără site' }} · {{ $item->contacts_count }} contacte · {{ $item->opportunities_count }} oportunități
                @else{{ $item->email ?: 'fără email' }} · {{ $item->phone ?: 'fără telefon' }} · {{ $item->company?->name ?? 'fără companie' }}@endif</td>
            <td class="small">{{ $item->created_at->format('d.m.Y') }}</td>
        </tr>
        @endforeach
        </tbody>
    </table></div>
    <p class="small">Contactele, lead-urile, oportunitățile, proiectele, notele, sarcinile și atașamentele înregistrării eliminate trec la cea păstrată; câmpurile goale se completează din cea eliminată.</p>
    <label class="check"><input type="checkbox" name="confirm" value="1" required> <span>Confirm unificarea. Înregistrarea eliminată este ștearsă definitiv.</span></label>
    <p style="margin-top:.75rem"><button class="btn btn--danger" type="submit">Unifică</button></p>
</form>
@empty
<p class="muted">Nicio dublură probabilă.</p>
@endforelse
@endforeach
@endsection

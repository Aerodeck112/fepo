@extends('admin.layout')
@section('title', 'Engineering Lab')
@php
    $text = fn (string $label, int $max, ?string $hint = null) => ['type' => 'text', 'label' => $label, 'max' => $max, 'hint' => $hint];
    $area = fn (string $label, int $max, int $rows = 3, ?string $hint = null) => ['type' => 'textarea', 'label' => $label, 'max' => $max, 'rows' => $rows, 'hint' => $hint];
    $glossaryField = ['type' => 'repeater', 'label' => 'Termeni', 'fields' => [
        ['name' => 'term', 'type' => 'text', 'label' => 'Termen', 'max' => $limits['glossary.term']],
        ['name' => 'text', 'type' => 'textarea', 'label' => 'Definiție', 'max' => $limits['glossary.text'], 'rows' => 3],
    ]];
@endphp
@section('content')
<div class="page-title"><div>
    <h1>Engineering Lab</h1>
    <p>Pagina <a href="{{ lroute('lab') }}" target="_blank" rel="noopener">FEPO Engineering Lab</a> și animația 3D din prima pagină. Textele de mai jos sunt cele în limba română; modelul 3D, reperele și mișcările nu se modifică de aici.</p>
</div></div>

<form method="post" action="{{ route('admin.lab.update') }}">
    @csrf @method('PUT')

    <div class="panel">
        <h2>Afișare</h2>
        <div class="field">
            <input type="hidden" name="enabled" value="0">
            <label class="check"><input type="checkbox" name="enabled" value="1" @checked(old('enabled', $enabled))> <span>Engineering Lab este activ</span></label>
            <p class="hint">Dezactivat: pagina răspunde cu „pagină inexistentă”, dispare din sitemap, iar secțiunea de prezentare a laboratorului nu se mai afișează.</p>
        </div>
        <div class="field">
            <input type="hidden" name="hero_animation" value="0">
            <label class="check"><input type="checkbox" name="hero_animation" value="1" @checked(old('hero_animation', $heroAnimation))> <span>Animația 3D din prima pagină este activă</span></label>
            <p class="hint">Dezactivată: prima pagină afișează doar imaginea statică a modelului, fără animația la derulare.</p>
        </div>
    </div>

    <div class="panel">
        <h2>Pagina</h2>
        @include('admin.fields.field', ['f' => $text('Titlul paginii', $limits['title']), 'name' => 'title', 'value' => old('title', $lab['title'])])
        @include('admin.fields.field', ['f' => $area('Introducere', $limits['lead'], 3), 'name' => 'lead', 'value' => old('lead', $lab['lead'])])
        @include('admin.fields.field', ['f' => $area('Avizul „'.$lab['notice_title'].'”', $limits['notice'], 4, 'Avizul apare mereu pe pagină, cu titlul „'.$lab['notice_title'].'”. Dacă îl goliți, se afișează textul inițial.'), 'name' => 'notice', 'value' => old('notice', $lab['notice'])])
        <p class="hint">Text simplu: etichetele HTML sunt eliminate la salvare. Un câmp golit revine la textul inițial.</p>
    </div>

    <div class="panel">
        <h2>Componentele ștanței</h2>
        <p class="small muted">Explicații generale despre rolul fiecărei componente a modelului demonstrativ. Nu introduceți toleranțe, capacități sau date despre utilaje care nu sunt confirmate.</p>
        @foreach ($lab['components'] as $key => $c)
            <fieldset class="field">
                <legend class="label">{{ $loop->iteration }}. {{ $defaults['components'][$key]['title'] }}</legend>
                @include('admin.fields.field', ['f' => $text('Denumire', $limits['component.title']), 'name' => "components[$key][title]", 'value' => old("components.$key.title", $c['title'])])
                @include('admin.fields.field', ['f' => $text('Rezumat', $limits['component.summary']), 'name' => "components[$key][summary]", 'value' => old("components.$key.summary", $c['summary'])])
                @include('admin.fields.field', ['f' => $area('Descriere', $limits['component.body'], 4), 'name' => "components[$key][body]", 'value' => old("components.$key.body", $c['body'])])
            </fieldset>
        @endforeach
    </div>

    <div class="panel">
        <h2>Fazele ciclului de ștanțare</h2>
        @foreach ($lab['phases'] as $ph)
            <fieldset class="field">
                <legend class="label">Faza {{ $loop->iteration }}</legend>
                @include('admin.fields.field', ['f' => $text('Titlu', $limits['phase.title']), 'name' => "phases[{$ph['key']}][title]", 'value' => old("phases.{$ph['key']}.title", $ph['title'])])
                @include('admin.fields.field', ['f' => $area('Text', $limits['phase.text'], 3), 'name' => "phases[{$ph['key']}][text]", 'value' => old("phases.{$ph['key']}.text", $ph['text'])])
            </fieldset>
        @endforeach
    </div>

    <div class="panel">
        <h2>Glosar</h2>
        <p class="small muted">Cel mult {{ $limits['glossary.max'] }} de termeni. Rândurile fără termen sau fără definiție nu se salvează; dacă eliminați toți termenii, se afișează glosarul inițial.</p>
        @include('admin.fields.field', ['f' => $glossaryField, 'name' => 'glossary', 'value' => old('glossary', $lab['glossary'])])
    </div>

    <button class="btn" type="submit">Salvează</button>
</form>

<form class="panel" method="post" action="{{ route('admin.lab.reset') }}" data-confirm="Toate textele modificate ale laboratorului vor fi înlocuite cu cele inițiale. Continuați?">
    @csrf
    <h2>Textele inițiale</h2>
    <p class="small muted">{{ $hasOverride ? 'Unele texte au fost modificate față de varianta inițială.' : 'Se afișează textele inițiale.' }} Setările de afișare de mai sus nu se schimbă.</p>
    <button class="btn btn--line" type="submit" @disabled(! $hasOverride)>Revino la textele inițiale</button>
</form>
@endsection

@component('emails._layout', ['title' => $q->reference])
<h1 style="font-size:20px;margin:0 0 16px;color:#0F1011">{{ __('Avem nevoie de câteva detalii') }}</h1>
<p>{{ __('Bună ziua, :name,', ['name' => $q->name]) }}</p>
<p>{{ __('Analizăm cererea :ref. Ca să vă putem face o ofertă corectă, vă rugăm să ne răspundeți la următoarele întrebări:', ['ref' => $q->reference]) }}</p>
<ol>
@foreach ($questions as $k)@if (isset(\App\Services\Offers\Clarifications::QUESTIONS[$k]))<li style="margin-bottom:6px">{{ __(\App\Services\Offers\Clarifications::QUESTIONS[$k]) }}</li>@endif
@endforeach
@if ($text !== '')<li style="margin-bottom:6px;white-space:pre-line">{{ $text }}</li>@endif
</ol>
<p>{{ __('Răspundeți direct la acest email; puteți atașa desene sau fișiere STEP. Dacă unele valori nu sunt încă stabilite, scrieți-ne ce știți: le completăm împreună.') }}</p>
@endcomponent

@php
    use App\Models\QuoteRequest;
    $isContact = $q->kind === 'contact';
    $deadline = trim(($q->deadline?->format('d.m.Y') ?? '').' '.($q->deadline_note ?? ''));
@endphp
@component('emails._layout', ['title' => $q->reference])
<h1 style="font-size:20px;margin:0 0 16px;color:#0B1020">{{ $isContact ? __('Am primit mesajul') : __('Am primit cererea de ofertă') }}</h1>
<p>{{ __('Bună ziua, :name,', ['name' => $q->name]) }}</p>
<p>{{ __('Vă mulțumim.') }} {{ $isContact ? __('Mesajul a fost înregistrat cu numărul :ref.', ['ref' => $q->reference]) : __('Cererea a fost înregistrată cu numărul :ref.', ['ref' => $q->reference]) }}</p>
<p style="margin:16px 0;padding:12px 16px;border:2px solid #0B1020;font-size:22px;font-weight:bold;letter-spacing:.06em;display:inline-block">{{ $q->reference }}</p>
@if ($isContact)
<p>{{ __('Mesajul a ajuns la echipa noastră. Vă răspundem pe email sau telefonic.') }}</p>
@else
<p>{{ __('Cererea a ajuns la departamentul comercial. Un inginer analizează datele și vă contactăm pentru clarificări, dacă lipsesc informații, apoi cu oferta.') }}</p>
@if ($q->drawing_after_nda)<p>{{ __('Ați indicat că trimiteți desenele după semnarea unui acord de confidențialitate (NDA). Vă contactăm pentru acest pas.') }}</p>@endif
@include('emails._rfq-rows', ['title' => __('Rezumatul cererii'), 'rows' => [
    __('Tipul proiectului') => $q->project_type ? __(QuoteRequest::PROJECT_TYPES[$q->project_type] ?? $q->project_type) : null,
    __('Consultanță tehnică') => $q->needs_consulting ? __('Da, am nevoie de consultanță tehnică') : null,
    __('Denumirea piesei') => $q->part_name, __('Material') => $q->material, __('Grosimea materialului') => $q->thickness,
    __('Dimensiuni aproximative') => $q->dimensions, __('Toleranțe solicitate') => $q->tolerances,
    __('Cantitate estimată') => $q->quantity, __('Volum anual de producție') => $q->annual_volume,
    __('Tipul operațiunii') => implode(', ', array_map(fn ($l) => __($l), $q->operationLabels())),
    __('Tipul ștanței') => isset(QuoteRequest::DIE_TYPES[$q->die_type]) ? __(QuoteRequest::DIE_TYPES[$q->die_type]) : null,
    __('Specificațiile presei') => $q->press_specs, __('Termen estimat') => $deadline,
    __('Cerințe speciale') => $q->special_requirements,
    __('Descriere') => $q->description ? \Illuminate\Support\Str::limit($q->description, 600) : null,
    __('Fișiere primite') => $q->files->isNotEmpty() ? $q->files->count() : null,
    __('Companie') => $q->company,
]])
@endif
<p style="margin-top:20px">{{ __('Pentru detalii suplimentare, răspundeți la acest email') }}@if (setting('company.phones')) {{ __('sau sunați-ne:') }} @foreach (setting('company.phones', []) as $p){{ $loop->first ? '' : ', ' }}{{ __($p['label']) }} {{ $p['number'] }}@endforeach @endif.</p>
<p style="color:#5c666e;font-size:12px">{{ __('Ați primit acest email pentru că ați trimis un formular pe :site. Datele sunt prelucrate conform Politicii de confidențialitate:', ['site' => parse_url(config('app.url'), PHP_URL_HOST)]) }} {{ page_url('politica-de-confidentialitate') }}</p>
@endcomponent

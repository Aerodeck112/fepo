@php
    use App\Models\QuoteRequest;
    $isContact = $q->kind === 'contact';
    $deadline = trim(($q->deadline?->format('d.m.Y') ?? '').' '.($q->deadline_note ?? ''));
    $attr = $q->attribution();
    $flagged = $q->files->whereIn('scan_status', ['flagged', 'infected', 'error']);
@endphp
@component('emails._layout', ['title' => $q->reference])
<h1 style="font-size:20px;margin:0 0 6px;color:#0B1020">{{ $isContact ? 'Mesaj nou' : 'Cerere de ofertă nouă' }} – {{ $q->reference }}</h1>
<p style="margin:0 0 4px;color:#465064;font-size:13px">Primită {{ $q->created_at?->format('d.m.Y H:i') }}@if ($q->projectTypeLabel()) · {{ $q->projectTypeLabel() }}@endif</p>
@if ($q->needs_consulting)<p style="margin:12px 0 0;padding:10px 12px;background:#E3ECFB;border-left:4px solid #0E4FC1"><strong>Clientul cere consultanță tehnică:</strong> nu cunoaște toate detaliile.</p>@endif
@if ($q->drawing_after_nda)<p style="margin:12px 0 0;padding:10px 12px;background:#FFF6DB;border-left:4px solid #B7791F"><strong>NDA:</strong> clientul trimite desenele după semnarea unui acord de confidențialitate.</p>@endif

@include('emails._rfq-rows', ['title' => 'Companie și contact', 'rows' => [
    'Companie' => $q->company, 'CUI / TVA' => $q->vat, 'Țara' => $q->delivery_country ? country_name($q->delivery_country, 'ro').' ('.$q->delivery_country.')' : null,
    'Localitate' => $q->city, 'Website' => $q->website,
    'Persoană de contact' => $q->name, 'Funcție' => $q->position, 'Email' => $q->email, 'Telefon' => $q->phone,
    'Limba clientului' => strtoupper((string) $q->locale), 'Acord marketing' => $q->marketing_consent ? 'Da' : 'Nu',
]])

@if (! $isContact)
@include('emails._rfq-rows', ['title' => 'Proiect și specificații tehnice', 'rows' => [
    'Tipul proiectului' => $q->projectTypeLabel(),
    'Denumirea piesei' => $q->part_name, 'Material' => $q->material, 'Grosime' => $q->thickness,
    'Dimensiuni aproximative' => $q->dimensions, 'Toleranțe solicitate' => $q->tolerances,
    'Cantitate estimată' => $q->quantity, 'Volum anual' => $q->annual_volume,
    'Tipul operațiunii' => implode(', ', $q->operationLabels()), 'Tipul ștanței' => QuoteRequest::DIE_TYPES[$q->die_type] ?? null,
    'Specificațiile presei' => $q->press_specs, 'Termen estimat' => $deadline,
    'Cerințe speciale' => $q->special_requirements,
]])
@endif

@if ($q->description)
<h2 style="font-size:13px;margin:22px 0 6px;color:#0E4FC1;text-transform:uppercase;letter-spacing:.08em">{{ $isContact ? 'Mesaj' : 'Descriere' }}</h2>
<p style="white-space:pre-wrap;margin:0">{{ $q->description }}</p>
@endif
@if ($q->message)
<h2 style="font-size:13px;margin:22px 0 6px;color:#0E4FC1;text-transform:uppercase;letter-spacing:.08em">Mesaj suplimentar</h2>
<p style="white-space:pre-wrap;margin:0">{{ $q->message }}</p>
@endif

@if ($q->files->isNotEmpty())
<h2 style="font-size:13px;margin:22px 0 6px;color:#0E4FC1;text-transform:uppercase;letter-spacing:.08em">Documentație ({{ $q->files->count() }})</h2>
{{-- Fișierele tehnice nu se atașează niciodată la email: se descarcă doar din administrare, după autentificare. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;border-top:2px solid #0B1020">
@foreach ($q->files as $f)
<tr><td style="padding:7px 10px 7px 0;border-bottom:1px solid #DDE2EA">{{ $f->original_name }}</td><td style="padding:7px 0;border-bottom:1px solid #DDE2EA;color:#465064;white-space:nowrap;text-align:right">{{ number_format($f->size / 1048576, 2, ',', '.') }} MB · {{ QuoteRequest::SCAN_STATUSES[$f->scan_status] ?? 'neverificat' }}</td></tr>
@endforeach
</table>
<p style="margin:8px 0 0;color:#465064;font-size:13px">Fișierele nu sunt atașate la acest email. Le descărcați din panoul de administrare.</p>
@if ($flagged->isNotEmpty())<p style="margin:8px 0 0;padding:10px 12px;background:#FCEDEC;border-left:4px solid #B3261E"><strong>Atenție:</strong> {{ $flagged->count() }} fișier(e) cu avertisment la verificare. Vedeți detaliile în administrare înainte de a le deschide.</p>@endif
@endif

@include('emails._rfq-rows', ['title' => 'Sursa cererii', 'rows' => [
    'Formular' => $q->source,
    'Responsabil' => $q->assignee?->name,
    'utm_source' => $attr['utm_source'] ?? null, 'utm_medium' => $attr['utm_medium'] ?? null, 'utm_campaign' => $attr['utm_campaign'] ?? null,
    'utm_term' => $attr['utm_term'] ?? null, 'utm_content' => $attr['utm_content'] ?? null,
    'Pagina de intrare' => $attr['landing'] ?? null, 'Site de proveniență' => $attr['referrer'] ?? null,
]])

<p style="margin:24px 0 0"><a href="{{ url('/admin/cereri/'.$q->id) }}" style="display:inline-block;background:#0E4FC1;color:#ffffff;padding:12px 18px;text-decoration:none;font-weight:bold">Deschide cererea în administrare</a></p>
@endcomponent

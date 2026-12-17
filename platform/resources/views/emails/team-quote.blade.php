@php
    $rows = [
        'Număr' => $q->reference, 'Tip' => $q->kind === 'contact' ? 'Mesaj (formular scurt)' : 'Cerere de ofertă',
        'Intrare' => \App\Models\QuoteRequest::ENTRIES[$q->entry] ?? null,
        'Responsabil' => trim(($q->owner?->name ?? 'nealocată').($q->assignee ? ' – '.$q->assignee->name : '')),
        'Implicate' => $q->companies->where('pivot.role', 'implicat')->pluck('name')->implode(', ') ?: null,
        'Limba clientului' => strtoupper((string) $q->locale), 'Țara de livrare' => $q->delivery_country,
        'Nume' => $q->name, 'Companie' => $q->company, 'Email' => $q->email, 'Telefon' => $q->phone, 'Localitate' => $q->city,
        'Proces' => \App\Models\QuoteRequest::PROCESSES[$q->process] ?? null, 'Finisaj' => \App\Models\QuoteRequest::FINISHES[$q->finish] ?? null,
        'Tip reper' => \App\Models\QuoteRequest::PART_TYPES[$q->part_type] ?? null, 'Aplicație' => $q->application,
        'Material' => $q->material, 'Grosime' => $q->thickness, 'Dimensiuni' => $q->dimensions, 'Toleranțe' => $q->tolerances,
        'Volum anual' => $q->annual_volume, 'Lot' => $q->lot_size, 'Cantitate' => $q->quantity, 'Greutate' => $q->weight,
        'Termen' => trim(($q->deadline?->format('d.m.Y') ?? '').' '.($q->deadline_note ?? '')),
        'Recomandare' => $q->needs_recommendation ? 'Clientul cere recomandarea procesului' : null,
        'NDA' => $q->drawing_after_nda ? 'Desenul vine după acordul de confidențialitate' : null,
        'Sursa' => $q->source, 'Marketing' => $q->marketing_consent ? 'Acord dat' : 'Fără acord',
    ];
@endphp
@component('emails._layout', ['title' => $q->reference])
<h1 style="font-size:20px;margin:0 0 16px;color:#0F1011">{{ $q->kind === 'contact' ? 'Mesaj nou' : 'Cerere de ofertă nouă' }} – {{ $q->reference }}</h1>
<table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px">
@foreach ($rows as $k => $v)@if ($v)<tr><td style="color:#5c666e;width:130px;border-bottom:1px solid #eef0f1;vertical-align:top">{{ $k }}</td><td style="border-bottom:1px solid #eef0f1">{{ $v }}</td></tr>@endif @endforeach
</table>
<h2 style="font-size:16px;margin:20px 0 8px">Descriere</h2>
<p style="white-space:pre-wrap;margin:0 0 16px">{{ $q->description }}</p>
@if ($q->files->isNotEmpty())<p style="margin:0 0 16px">Fișiere atașate: {{ $q->files->count() }} (disponibile doar în panoul de administrare).</p>@endif
<p><a href="{{ url('/admin/cereri/'.$q->id) }}" style="display:inline-block;background:#FFC40E;color:#0F1011;padding:12px 18px;text-decoration:none;font-weight:bold">Deschide cererea în administrare</a></p>
@endcomponent

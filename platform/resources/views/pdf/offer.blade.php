@php
    $q = $o->quote;
    $r = $o->result ?? [];
    $in = $o->inputs ?? [];
    $loc = app()->getLocale();
    // Separatori zecimali după limbă; fără dependență de intl pe hosting.
    $dec = $loc === 'en' ? '.' : ',';
    $th = ['en' => ',', 'de' => '.', 'it' => '.', 'ro' => '.', 'hu' => ' ', 'bg' => ' ', 'fr' => ' '][$loc] ?? ' ';
    $num = fn ($v, $d = 2) => number_format((float) $v, $d, $dec, $th);
    $money = fn ($v, $d = 2) => $num($v, $d).' '.$o->currency;
    $date = fn ($d) => $d?->format($loc === 'en' ? 'Y-m-d' : 'd.m.Y');
    $country = function ($code) use ($loc) {
        if (! $code) return null;
        return class_exists(\Locale::class) ? \Locale::getDisplayRegion('-'.$code, $loc) : $code;
    };
    $issuer = $o->issuer;
    $mat = $r['ok'] ?? false ? ($o->rateCard?->rates['materials'][$in['material'] ?? ''] ?? null) : null;
    $procLabel = [
        'stantare' => __('Ștanțare'), 'cnc' => __('Prelucrare CNC'), 'edm' => __('Electroeroziune'), 'zincare' => __('Zincare electrolitică'),
    ][$in['process'] ?? ''] ?? null;
    $tool = $r['tool'] ?? null;
    $issuedAt = $o->sales_approved_at ?? now();
@endphp
<!DOCTYPE html>
<html lang="{{ $loc }}">
<head>
<meta charset="utf-8">
<title>{{ $o->number() }}</title>
<style>
    @page { margin: 22mm 18mm 20mm; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5pt; color: #0F1011; line-height: 1.45; }
    .brand { border-bottom: 3pt solid #FFC40E; padding-bottom: 6pt; margin-bottom: 14pt; }
    .brand b { font-size: 17pt; letter-spacing: 1pt; }
    .brand span { float: right; font-size: 8.5pt; color: #5c666e; text-align: right; }
    h1 { font-size: 14pt; margin: 0 0 2pt; }
    h2 { font-size: 10.5pt; margin: 16pt 0 6pt; text-transform: uppercase; letter-spacing: .5pt; }
    .muted { color: #5c666e; }
    table { width: 100%; border-collapse: collapse; }
    .kv td { padding: 2.5pt 0; vertical-align: top; }
    .kv td:first-child { width: 36%; color: #5c666e; }
    .two td { width: 50%; vertical-align: top; padding-right: 12pt; }
    .prices th, .prices td { border-bottom: .6pt solid #c9ced3; padding: 5pt 6pt; text-align: right; }
    .prices th:first-child, .prices td:first-child { text-align: left; }
    .prices th { background: #E9ECEF; font-size: 8.5pt; text-transform: uppercase; }
    .tool { background: #0F1011; color: #fff; padding: 8pt 10pt; margin-top: 4pt; }
    .tool b { color: #FFC40E; font-size: 12pt; }
    .note { font-size: 8.5pt; color: #5c666e; margin-top: 10pt; }
    .sign td { padding-top: 14pt; font-size: 8.5pt; }
    .draft { position: fixed; top: 40%; left: 0; right: 0; text-align: center; font-size: 40pt; color: #f1f3f4; transform: rotate(-24deg); z-index: -1; }
    .keep { page-break-inside: avoid; }
    footer { position: fixed; bottom: -12mm; left: 0; right: 0; font-size: 7.5pt; color: #5c666e; border-top: .5pt solid #c9ced3; padding-top: 3pt; }
</style>
</head>
<body>
@if ($draft)<div class="draft">{{ __('CIORNĂ – NU ESTE O OFERTĂ') }}</div>@endif
<footer>ARGENTO GROUP · {{ $issuer?->legal_name ?: $issuer?->name }}@if ($issuer?->cui) · {{ $issuer->cui }}@endif · {{ company_email() }} · {{ $o->number() }}</footer>

<div class="brand"><b>ARGENTO GROUP</b><span>{{ company_email() }}@foreach (setting('company.phones', []) as $p)<br>{{ $p['number'] }}@endforeach</span></div>

<h1>{{ __('Ofertă tehnico-comercială') }} {{ $o->number() }}</h1>
<p class="muted">{{ __('Revizia :n', ['n' => $o->revision]) }} · {{ __('Data') }}: {{ $date($issuedAt) }} · {{ __('Valabilă până la') }}: {{ $date($issuedAt->copy()->addDays($o->validity_days)) }}</p>

<table class="two"><tr>
    <td>
        <h2>{{ __('Ofertant') }}</h2>
        <table class="kv">
            <tr><td>{{ __('Firma') }}</td><td>{{ $issuer?->legal_name ?: ($issuer?->name ?: 'ARGENTO GROUP') }}</td></tr>
            @if ($issuer?->cui)<tr><td>{{ __('Cod de TVA') }}</td><td>{{ $issuer->cui }}</td></tr>@endif
            <tr><td>{{ __('Contact') }}</td><td>{{ company_email() }}</td></tr>
        </table>
    </td>
    <td>
        <h2>{{ __('Client') }}</h2>
        <table class="kv">
            @if ($q->company)<tr><td>{{ __('Firma') }}</td><td>{{ $q->company }}</td></tr>@endif
            <tr><td>{{ __('Persoana de contact') }}</td><td>{{ $q->name }}</td></tr>
            <tr><td>{{ __('Cererea') }}</td><td>{{ $q->reference }}, {{ $date($q->created_at) }}</td></tr>
        </table>
    </td>
</tr></table>

<h2>{{ __('Ipotezele ofertei') }}</h2>
<table class="kv">
    @if ($procLabel)<tr><td>{{ __('Proces') }}</td><td>{{ $procLabel }}@if (! empty($in['zinc']) && ($in['process'] ?? '') !== 'zincare'), {{ __('cu zincare electrolitică') }}@endif</td></tr>@endif
    @if ($mat)<tr><td>{{ __('Material') }}</td><td>{{ $mat['label'] }}@if (! empty($in['thickness_mm'])), {{ $num($in['thickness_mm'], 2) }} mm @endif</td></tr>@endif
    @if (! empty($in['net_mass_kg']))<tr><td>{{ __('Masă netă pe piesă') }}</td><td>{{ $num($in['net_mass_kg'], 3) }} kg</td></tr>@endif
    @if (! empty($in['lot_size']))<tr><td>{{ __('Lot de fabricație') }}</td><td>{{ $num($in['lot_size'], 0) }} {{ __('buc.') }}</td></tr>@endif
    <tr><td>{{ __('Livrare') }}</td><td>{{ ! empty($in['transport_country']) ? __('inclusă, până în :country', ['country' => $country($in['transport_country'])]) : __('franco fabrică, transportul nu este inclus') }}@if ($o->incoterm) ({{ $o->incoterm }})@endif</td></tr>
</table>

@if ($tool)
<h2>{{ __('Ștanța') }}</h2>
@if ($tool['mode'] === 'separat')
<div class="tool">{{ __('Proiectarea și execuția ștanței, cost unic') }}: <b>{{ $money($tool['total']) }}</b></div>
<p class="note">{{ __('Costul ștanței se facturează o singură dată și nu este inclus în prețul pe piesă.') }}</p>
@else
<p>{{ __('Costul ștanței este inclus în prețul piesei, amortizat pe :qty bucăți.', ['qty' => $num($tool['amortization_qty'], 0)]) }}</p>
@endif
@endif

<h2>{{ __('Prețul pe piesă, pe trepte de cantitate') }}</h2>
<table class="prices">
    <thead><tr><th>{{ __('Cantitate') }}</th><th>{{ __('Preț pe piesă') }}</th><th>{{ __('Valoare') }}</th></tr></thead>
    <tbody>
    @foreach ($r['tiers'] ?? [] as $t)
        <tr><td>{{ $num($t['qty'], 0) }} {{ __('buc.') }}</td><td>{{ $money($t['price'], 4) }}</td><td>{{ $money($t['total']) }}</td></tr>
    @endforeach
    </tbody>
</table>

<div class="keep">
<h2>{{ __('Condiții') }}</h2>
<table class="kv">
    <tr><td>{{ __('Moneda') }}</td><td>{{ $o->currency }}</td></tr>
    <tr><td>{{ __('Termen de livrare') }}</td><td>{{ $o->lead_time ?: '—' }}</td></tr>
    @if ($o->payment_terms)<tr><td>{{ __('Plată') }}</td><td>{{ $o->payment_terms }}</td></tr>@endif
    <tr><td>{{ __('Valabilitate') }}</td><td>{{ trans_choice('{1} :count zi|[2,*] :count zile', $o->validity_days) }}</td></tr>
</table>
@if ($o->client_notes)<p style="white-space: pre-line">{{ $o->client_notes }}</p>@endif
<p class="note">{{ __('Prețurile se bazează pe ipotezele de mai sus și pe documentația primită. O modificare a desenului, a materialului sau a volumelor poate schimba oferta.') }}</p>

</div>
<table class="sign keep"><tr>
    <td>{{ __('Validare tehnică') }}: {{ $o->engineerApprover?->name ?? '—' }}@if ($o->engineer_approved_at), {{ $date($o->engineer_approved_at) }}@endif</td>
    <td>{{ __('Aprobare comercială') }}: {{ $o->salesApprover?->name ?? '—' }}@if ($o->sales_approved_at), {{ $date($o->sales_approved_at) }}@endif</td>
</tr></table>
</body>
</html>

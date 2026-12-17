{{-- Tabel curat cu rânduri etichetă / valoare; rândurile goale sunt omise. $rows = ['Etichetă' => 'valoare', ...] --}}
@php $rows = array_filter($rows, fn ($v) => $v !== null && $v !== ''); @endphp
@if ($rows)
@if (! empty($title))<h2 style="font-size:13px;margin:22px 0 6px;color:#0E4FC1;text-transform:uppercase;letter-spacing:.08em">{{ $title }}</h2>@endif
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;border-top:2px solid #0B1020">
@foreach ($rows as $k => $v)
<tr><td style="padding:7px 10px 7px 0;color:#465064;width:38%;border-bottom:1px solid #DDE2EA;vertical-align:top">{{ $k }}</td><td style="padding:7px 0;border-bottom:1px solid #DDE2EA;vertical-align:top;white-space:pre-line">{{ $v }}</td></tr>
@endforeach
</table>
@endif

{{-- Tabel cu bare SVG. Variabile: $rows (etichetă => număr), $caption, $head (opțional) --}}
@php $max = max(1, $rows ? max($rows) : 1); $sum = array_sum($rows); @endphp
@if (! $rows)<p class="muted">Nu există date în perioada aleasă.</p>@else
<table class="bars"><caption class="sr-only">{{ $caption }}</caption>
    <thead class="sr-only"><tr><th scope="col">{{ $head ?? 'Categorie' }}</th><th scope="col">Grafic</th><th scope="col">Număr</th><th scope="col">Pondere</th></tr></thead>
    <tbody>
    @foreach ($rows as $label => $n)
    <tr><th scope="row">{{ $label }}</th>
        <td class="bars__bar"><svg viewBox="0 0 100 10" preserveAspectRatio="none" role="presentation" focusable="false"><rect x="0" y="0" height="10" width="{{ round($n * 100 / $max, 2) }}"/></svg></td>
        <td class="num">{{ $n }}</td><td class="num small muted">{{ $sum ? number_format($n * 100 / $sum, 0) : 0 }} %</td></tr>
    @endforeach
    </tbody>
</table>
@endif

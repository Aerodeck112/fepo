{{-- Tabel de specificații: coloanele separate prin „|”, câte un rând pe linie. Prima celulă a rândului este antetul lui. --}}
@php
    $gate = ! empty($d['claim']) ? \App\Support\Claims::show($d['claim']) : ['pending' => false];
    $cols = array_map('trim', explode('|', (string) ($d['columns'] ?? '')));
    $rows = array_values(array_filter(array_map(fn ($l) => array_map('trim', explode('|', $l)), preg_split('/\r?\n/', trim((string) ($d['rows'] ?? '')))), fn ($r) => implode('', $r) !== ''));
@endphp
@if ($gate && $rows)
<section class="sec sec--tight {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @if (! empty($d['heading']))<h2 class="h-md">{{ $d['heading'] }} @if ($gate['pending'])<span class="badge badge--warn">{{ __('de validat') }}</span>@endif</h2>@endif
        @if (! empty($d['intro']))<p class="muted">{{ $d['intro'] }}</p>@endif
        <div class="spec-wrap matrix-wrap" role="region" aria-label="{{ $d['heading'] ?? '' }}" tabindex="0">
            <table class="spec">
                @if (array_filter($cols))<thead><tr>@foreach ($cols as $col)<th scope="col">{{ $col }}</th>@endforeach</tr></thead>@endif
                <tbody>
                    @foreach ($rows as $r)
                        <tr>@foreach ($r as $k => $cell)@if ($k === 0)<th scope="row">{{ $cell }}</th>@else<td>{{ $cell }}</td>@endif @endforeach</tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if (! empty($d['note']))<p class="small muted spec__note">{{ $d['note'] }}</p>@endif
    </div>
</section>
@endif

{{-- Limite tehnice din registrul afirmațiilor: un rând apare doar dacă afirmația lui e publicabilă. Vorbește ca ARGENTO GROUP: fără companie pe rând. --}}
@php
    use App\Support\Claims;
    $rows = collect($d['items'] ?? [])->map(fn ($r) => [
        'label' => $r['label'] ?? '',
        'c' => ! empty($r['claim']) ? Claims::show($r['claim']) : null,
    ])->filter(fn ($r) => $r['c'] && $r['label'] !== '');
@endphp
@if ($rows->isNotEmpty())
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        <div class="matrix-wrap" role="region" aria-label="{{ $d['heading'] ?? __('Limite confirmate') }}" tabindex="0">
            <table class="cap-table cap-table--wide">
                <thead><tr><th scope="col">{{ __('Parametru') }}</th><th scope="col">{{ __('Valoare') }}</th><th scope="col">{{ __('Unitate') }}</th></tr></thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr @class(['is-pending' => $r['c']['pending']])>
                            <th scope="row">{{ $r['label'] }} @if ($r['c']['pending'])<span class="badge badge--warn">{{ __('de validat') }}</span>@endif</th>
                            <td><span class="cota">{{ $r['c']['claim']->value }}</span></td>
                            <td>{{ $r['c']['claim']->unit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

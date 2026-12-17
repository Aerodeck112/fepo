{{-- Utilajele publicate (cu afirmație publicabilă, dacă are una). Fără utilaje confirmate: textul „empty”. --}}
@php
    use App\Models\Claim;
    use App\Support\Claims;
    $ok = function (?int $id) { if (! $id) { return true; } $cl = Claim::find($id); return $cl && Claims::show($cl->key); };
    $machines = \App\Models\Machine::where('is_published', true)->with(['company', 'technology'])->orderBy('sort')->get()->filter(fn ($m) => $ok($m->claim_id));
@endphp
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        @if ($machines->isNotEmpty())
            <div class="matrix-wrap" role="region" aria-label="{{ $d['heading'] ?? __('Utilaje') }}" tabindex="0">
                <table class="cap-table cap-table--wide">
                    <thead><tr><th scope="col">{{ __('Utilaj') }}</th><th scope="col">{{ __('Producător și model') }}</th><th scope="col">{{ __('Capacitate') }}</th><th scope="col">{{ __('Companie') }}</th></tr></thead>
                    <tbody>
                        @foreach ($machines as $m)
                            <tr>
                                <th scope="row">{{ $m->tr('name') ?: $m->name }}@if ($m->year) <span class="muted">({{ $m->year }})</span>@endif</th>
                                <td>{{ trim($m->maker.' '.$m->model) }}</td>
                                <td>@if ($m->capacity)<span class="cota">{{ $m->capacity }}</span> {{ $m->capacity_unit }}@endif</td>
                                <td>@if ($m->company)<a href="{{ page_url($m->company->key) }}">{{ $m->company->name }}</a>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif (! empty($d['empty']))
            <p class="pending"><span class="badge badge--line">{{ __('În validare') }}</span> {{ $d['empty'] }}</p>
        @endif
    </div>
</section>

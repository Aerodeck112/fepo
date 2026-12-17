{{-- Matricea proces × companie, din legăturile companiilor cu tehnologiile (doar cele cu afirmație publicabilă). --}}
@php
    use App\Models\Claim;
    use App\Support\Claims;
    $loc = app()->getLocale();
    $companies = \App\Models\Company::where('is_published', true)->where('in_hub', true)->orderBy('sort')->with('technologies')->get();
    $techs = \App\Models\Technology::where('is_published', true)->orderBy('sort')->get()->filter(fn ($t) => $t->availableIn($loc, ['slug', 'title']));
    $ok = function (?int $id) { if (! $id) { return true; } $cl = Claim::find($id); return $cl && Claims::show($cl->key); };
    $cell = function ($company, $tech) use ($ok) {
        $t = $company->technologies->firstWhere('id', $tech->id);
        return $t && $ok($t->pivot->claim_id) ? $t->pivot->role : null;
    };
@endphp
@if ($companies->isNotEmpty() && $techs->isNotEmpty())
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        <div class="matrix-wrap" role="region" aria-label="{{ $d['heading'] ?? __('Procese') }}" tabindex="0">
            <table class="matrix">
                <thead>
                    <tr><th scope="col">{{ __('Proces') }}</th>@foreach ($companies as $c)<th scope="col"><a href="{{ page_url($c->key) }}">{{ $c->name }}</a></th>@endforeach</tr>
                </thead>
                <tbody>
                    @foreach ($techs as $t)
                        <tr>
                            <th scope="row"><a href="{{ $t->url() }}">{{ $t->tr('nav') ?: $t->tr('title') }}</a></th>
                            @foreach ($companies as $c)
                                @php $role = $cell($c, $t); @endphp
                                <td @class(['matrix__cell', 'is-exec' => $role === 'executant', 'is-collab' => $role === 'colaborare'])>
                                    @if ($role === 'executant')<span class="matrix__dot" aria-hidden="true"></span> {{ __('execută') }}@elseif ($role === 'colaborare')<span class="matrix__dot matrix__dot--line" aria-hidden="true"></span> {{ __('în colaborare') }}@else<span class="sr-only">{{ __('nu') }}</span><span aria-hidden="true">–</span>@endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

{{-- Certificările sistemelor de management: titularul și organismul de certificare, doar cu afirmația din registru publicabilă. --}}
@php
    $gate = \App\Support\Claims::show($d['claim'] ?? 'grup.iso');
    $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['standard'])));
@endphp
@if ($gate && $items)
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        @if ($gate['pending'])<p><span class="badge badge--warn">{{ __('de validat') }}</span></p>@endif
        <ul class="certs">
            @foreach ($items as $item)
                <li class="cert">
                    <svg class="cert__seal" viewBox="0 0 120 120" aria-hidden="true"><circle class="cert__ring" cx="60" cy="60" r="52"/><circle class="cert__ring cert__ring--in" cx="60" cy="60" r="40"/><path class="cert__tick" d="M42 61l12 12 26-28"/></svg>
                    <p class="cert__std">{{ $item['standard'] }}</p>
                    @if (! empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
                    <dl class="co-kv">
                        @if (! empty($d['holder']))<div><dt>{{ __('Titular') }}</dt><dd>{{ $d['holder'] }}</dd></div>@endif
                        @if (! empty($d['issuer']))<div><dt>{{ __('Organism de certificare') }}</dt><dd>{{ $d['issuer'] }}</dd></div>@endif
                    </dl>
                </li>
            @endforeach
        </ul>
        @if (! empty($d['note']))<p class="small muted certs__note">{{ $d['note'] }}</p>@endif
    </div>
</section>
@endif

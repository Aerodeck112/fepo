{{-- Profilul unei companii din grup: text, procesele pe care le execută, locațiile și datele de identificare.
     Procesele și locațiile apar doar dacă afirmația lor din registru este publicabilă. --}}
@php
    use App\Models\Claim;
    use App\Support\Claims;
    $c = \App\Models\Company::byKey($d['company'] ?? '');
    $ok = function (?int $id) { if (! $id) { return true; } $cl = Claim::find($id); return $cl && Claims::show($cl->key); };
    $loc = app()->getLocale();
    $techs = $c ? $c->technologies()->where('is_published', true)->orderBy('sort')->get()
        ->filter(fn ($t) => $t->availableIn($loc, ['slug', 'title']) && $ok($t->pivot->claim_id)) : collect();
    $locations = $c ? $c->locations->filter(fn ($l) => $ok($l->claim_id)) : collect();
    $icon = ['grup-simex' => 'icon-press', 'fepo' => 'icon-die', 'elgarom' => 'icon-bath'][$c?->key] ?? null;
    $isOperator = $c && $c->legal_name && $c->legal_name === setting('company.legal_name');
@endphp
@if ($c && $c->is_published)
<section class="sec sec--white">
    <div class="wrap co-profile">
        <div class="co-profile__main">
            @if ($c->tr('role'))<p class="eyebrow">{{ $c->tr('role') }}</p>@endif
            @if (! empty($d['heading']))<h2>{{ $d['heading'] }}</h2>@endif
            <div class="prose">{{ md($d['body'] ?? '') ?: $c->tr('summary') }}</div>
        </div>
        <aside class="co-profile__side" aria-label="{{ __('Date despre :name', ['name' => $c->name]) }}">
            @if ($icon)<x-illus :name="$icon" :decorative="true" class="co-profile__icon" />@endif
            @if ($techs->isNotEmpty())
                <h2 class="h-sm">{{ __('Procese') }}</h2>
                <ul class="co-list">
                    @foreach ($techs as $t)
                        <li><a href="{{ $t->url() }}">{{ $t->tr('nav') ?: $t->tr('title') }}</a> <span class="badge badge--line">{{ $t->pivot->role === 'colaborare' ? __('în colaborare') : __('execută') }}</span></li>
                    @endforeach
                </ul>
            @endif
            @if ($locations->isNotEmpty())
                <h2 class="h-sm">{{ __('Locații') }}</h2>
                <ul class="co-list">
                    @foreach ($locations as $l)
                        <li><strong>{{ $l->name }}</strong><br>{{ collect([$l->street, $l->city, $l->county ? __('jud. :c', ['c' => $l->county]) : null])->filter()->implode(', ') }}</li>
                    @endforeach
                </ul>
            @endif
            @if ($c->legal_name || $c->cui || $c->website || $c->phone)
                <h2 class="h-sm">{{ __('Date de identificare') }}</h2>
                <dl class="co-kv">
                    @if ($c->legal_name)<div><dt>{{ __('Denumire') }}</dt><dd>{{ $c->legal_name }}</dd></div>@endif
                    @if ($c->cui)<div><dt>{{ __('CUI') }}</dt><dd>{{ $c->cui }}</dd></div>@endif
                    @if ($isOperator && setting('company.reg_com'))<div><dt>{{ __('Nr. Reg. Com.') }}</dt><dd>{{ setting('company.reg_com') }}</dd></div>@endif
                    @if ($c->phone)<div><dt>{{ __('Telefon') }}</dt><dd><a href="{{ tel_href($c->phone) }}" data-track="contact_click" data-track-label="telefon">{{ $c->phone }}</a></dd></div>@endif
                    @if ($c->website)<div><dt>{{ __('Site') }}</dt><dd><a href="{{ safe_url($c->website) }}" rel="noopener" target="_blank">{{ parse_url($c->website, PHP_URL_HOST) }}<span class="sr-only"> {{ __('(se deschide într-o filă nouă)') }}</span></a></dd></div>@endif
                </dl>
            @endif
        </aside>
    </div>
</section>
@endif

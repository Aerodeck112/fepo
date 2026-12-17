@php $companies = \App\Models\Company::where('is_published', true)->where('in_hub', true)->orderBy('sort')->get(); @endphp
@if ($companies->isNotEmpty())
<section class="sec sec--zinc">
    <div class="wrap">
        @include('sections._head', ['d' => $d])
        <ul class="companies">
            @foreach ($companies as $c)
                <li class="company">
                    @php $icon = ['grup-simex' => 'icon-press', 'fepo' => 'icon-die', 'elgarom' => 'icon-bath'][$c->key] ?? null; @endphp
                    @if ($icon)<x-illus :name="$icon" :decorative="true" class="company__icon" />@endif
                    <h3>{{ $c->name }}</h3>
                    @if ($c->tr('role'))<p class="company__role">{{ $c->tr('role') }}</p>@endif
                    @if ($c->tr('summary'))<p>{{ $c->tr('summary') }}</p>@endif
                    @if ($c->website)<p class="small"><a href="{{ $c->website }}" rel="noopener" target="_blank">{{ parse_url($c->website, PHP_URL_HOST) }}</a></p>@endif
                </li>
            @endforeach
        </ul>
        @include('partials.facts')
    </div>
</section>
@endif

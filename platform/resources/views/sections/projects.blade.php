@php $items = \App\Models\Project::published()->get(); @endphp
@if ($items->isNotEmpty() || ! empty($d['empty']))
<section class="sec {{ $tone ?? 'sec--white' }}">
    <div class="wrap">
        @include('sections._head')
        @if ($items->isEmpty())
            <p class="pending"><span class="badge badge--line">{{ __('În pregătire') }}</span> {{ $d['empty'] }}</p>
        @else
        <div class="tiles">
            @foreach ($items as $p)
                <a class="tile" href="{{ project_url($p) }}">
                    @if ($p->cover_id)<x-img :media="$p->cover_id" sizes="(max-width: 700px) 100vw, 33vw" />@endif
                    <h3>{{ $p->title }}</h3>
                    @if ($p->summary)<p>{{ $p->summary }}</p>@endif
                </a>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

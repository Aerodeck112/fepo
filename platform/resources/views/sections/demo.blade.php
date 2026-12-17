@php $tech = \App\Models\Technology::byProcess($d['technology'] ?? ''); @endphp
@if ($tech && $tech->is_published && $tech->has_demo && $tech->availableIn(app()->getLocale(), ['slug', 'title', 'lead']))
    @include('partials.demo-stamping', ['tech' => $tech, 'intro' => $d['intro'] ?? null, 'moreUrl' => $tech->url()])
@endif

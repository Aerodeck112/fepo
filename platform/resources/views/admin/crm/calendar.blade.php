@extends('admin.layout')
@section('title', 'Calendar')
@section('content')
<div class="page-title"><div><h1>Calendar – {{ $title }}</h1><p>Termenele sarcinilor și ale oportunităților deschise</p></div>
<div class="btn-row">
    <a class="btn btn--line" href="{{ route('admin.crm.calendar', ['luna' => $prev, 'scope' => $scope]) }}" rel="prev">‹ Luna anterioară</a>
    <a class="btn btn--line" href="{{ route('admin.crm.calendar', ['scope' => $scope]) }}">Azi</a>
    <a class="btn btn--line" href="{{ route('admin.crm.calendar', ['luna' => $next, 'scope' => $scope]) }}" rel="next">Luna următoare ›</a>
</div></div>
<nav class="locale-tabs" aria-label="Filtru calendar">
    <a href="{{ route('admin.crm.calendar', ['luna' => $month->format('Y-m'), 'scope' => 'mine']) }}" @if ($scope === 'mine') aria-current="page" @endif>Ale mele</a>
    <a href="{{ route('admin.crm.calendar', ['luna' => $month->format('Y-m'), 'scope' => 'all']) }}" @if ($scope === 'all') aria-current="page" @endif>Toată echipa</a>
</nav>
<div class="table-wrap"><table class="cal">
    <caption class="sr-only">{{ $title }}</caption>
    <thead><tr>@foreach (['Luni', 'Marți', 'Miercuri', 'Joi', 'Vineri', 'Sâmbătă', 'Duminică'] as $d)<th scope="col">{{ $d }}</th>@endforeach</tr></thead>
    <tbody>
    @foreach ($weeks as $week)
    <tr>
        @foreach ($week as $day)
        @php $key = $day->format('Y-m-d'); $list = $events[$key] ?? []; @endphp
        <td class="cal__day {{ $day->month !== $month->month ? 'cal__day--out' : '' }} {{ $day->isToday() ? 'cal__day--today' : '' }}">
            <span class="cal__num">{{ $day->day }}@if ($day->isToday()) <span class="sr-only">(azi)</span>@endif</span>
            @foreach ($list as $e)
                <a class="cal__event cal__event--{{ $e['kind'] }} {{ $e['done'] ? 'cal__event--done' : '' }} {{ $e['late'] ? 'cal__event--late' : '' }}" href="{{ $e['url'] }}">
                    <span class="sr-only">{{ $e['kind'] === 'task' ? 'Sarcină' : 'Termen oportunitate' }}{{ $e['done'] ? ', finalizată' : '' }}{{ $e['late'] ? ', întârziată' : '' }}:</span>
                    @if ($e['time'])<span class="cal__time">{{ $e['time'] }}</span> @endif{{ $e['title'] }}</a>
            @endforeach
        </td>
        @endforeach
    </tr>
    @endforeach
    </tbody>
</table></div>
<p class="small muted cal__legend"><span class="cal__event cal__event--task">Sarcină</span> <span class="cal__event cal__event--opp">Termen oportunitate</span> <span class="cal__event cal__event--task cal__event--late">Întârziat</span> <span class="cal__event cal__event--task cal__event--done">Finalizat</span></p>
@endsection

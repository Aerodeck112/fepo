{{-- Cifrele grupului: fiecare apare doar dacă afirmația din registru este aprobată (vezi App\Support\Claims). --}}
@php
    use App\Support\Claims;
    $facts = array_values(array_filter([
        ($c = Claims::show('grup.vechime')) ? ['v' => __('Peste :n ani', ['n' => $c['claim']->value]), 'l' => __('de experiență în ștanțare și componente metalice'), 'p' => $c['pending']] : null,
        ($c = Claims::show('stantare.prese')) ? ['v' => $c['claim']->value.' '.$c['claim']->unit, 'l' => __('prese pentru ștanțare progresivă'), 'p' => $c['pending']] : null,
        ($c = Claims::show('grup.iso')) ? ['v' => 'ISO 9001 · 14001 · 45001', 'l' => __('sisteme de management certificate la Grup Simex'), 'p' => $c['pending']] : null,
        ($c = Claims::show('zincare.gabarit')) ? ['v' => $c['claim']->value.' '.$c['claim']->unit, 'l' => __('gabarit maxim la zincare pe dispozitiv'), 'p' => $c['pending']] : null,
    ]));
@endphp
@if ($facts)
    <dl class="facts">
        @foreach ($facts as $f)
            <div class="fact"><dt>{{ $f['v'] }}</dt><dd>{{ $f['l'] }} @if ($f['p'])<span class="badge badge--warn">{{ __('de validat') }}</span>@endif</dd></div>
        @endforeach
    </dl>
@endif

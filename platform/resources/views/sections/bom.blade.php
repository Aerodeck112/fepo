{{-- Serviciile, ca tabelul de componente al unui desen de ansamblu: poziție, denumire, descriere. --}}
@php $items = array_values(array_filter($d['items'] ?? [], fn ($i) => ! empty($i['title']))); @endphp
@if ($items)
<section class="sec sec--white">
    <div class="wrap bom">
        <div class="bom__head">@include('sections._head')</div>
        <table class="bom__table">
            <thead><tr><th scope="col">{{ __('Poz.') }}</th><th scope="col">{{ __('Denumire') }}</th><th scope="col">{{ __('Descriere') }}</th></tr></thead>
            <tbody>
                @foreach ($items as $i => $it)
                    <tr>
                        <td class="bom__pos">{{ $i + 1 }}</td>
                        <th scope="row">@if (! empty($it['url']))<a href="{{ link_url($it['url']) }}">{{ $it['title'] }}</a>@else{{ $it['title'] }}@endif</th>
                        <td>{{ $it['text'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endif

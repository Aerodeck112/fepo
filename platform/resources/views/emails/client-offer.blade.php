@component('emails._layout', ['title' => $o->number()])
<h1 style="font-size:20px;margin:0 0 16px;color:#0F1011">{{ __('Oferta :number', ['number' => $o->number()]) }}</h1>
<p>{{ __('Bună ziua, :name,', ['name' => $q->name]) }}</p>
<p>{{ __('Vă trimitem atașat oferta pentru cererea :ref (revizia :n).', ['ref' => $q->reference, 'n' => $o->revision]) }} {{ __('Oferta este valabilă până la :date.', ['date' => $o->validUntil()?->format(app()->getLocale() === 'en' ? 'Y-m-d' : 'd.m.Y')]) }}</p>
@if ($o->revision > 1)<p>{{ __('Această revizie înlocuiește oferta trimisă anterior pentru aceeași cerere.') }}</p>@endif
<p>{{ __('Pentru întrebări sau modificări, răspundeți la acest email și menționați numărul ofertei.') }}</p>
@endcomponent

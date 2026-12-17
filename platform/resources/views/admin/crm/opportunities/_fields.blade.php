{{-- Câmpurile comune formularului de oportunitate. Variabile: $o (poate fi nou), $companies, $contacts, $users --}}
@php use App\Models\Crm\Concerns; @endphp
<div class="field"><label for="o-title">Titlu</label><input class="input" id="o-title" name="title" value="{{ old('title', $o->title) }}" required maxlength="255"></div>
<div class="grid-2">
    <div class="field"><label for="o-company">Companie</label><select class="select" id="o-company" name="company_id"><option value="">—</option>@foreach ($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id', $o->company_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="field"><label for="o-contact">Contact</label><select class="select" id="o-contact" name="contact_id"><option value="">—</option>@foreach ($contacts as $c)<option value="{{ $c->id }}" @selected(old('contact_id', $o->contact_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="field"><label for="o-assignee">Responsabil</label><select class="select" id="o-assignee" name="assignee_id"><option value="">Nealocată</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(old('assignee_id', $o->assignee_id) == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
    <div class="field"><label for="o-priority">Prioritate</label><select class="select" id="o-priority" name="priority">@foreach (Concerns::PRIORITIES as $k => $l)<option value="{{ $k }}" @selected(old('priority', $o->priority ?? 'normala') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label for="o-due">Termen intern</label><input class="input" type="date" id="o-due" name="due_date" value="{{ old('due_date', $o->due_date?->format('Y-m-d')) }}"></div>
    <div class="field"><label for="o-country">Țară (cod ISO, 2 litere)</label><input class="input" id="o-country" name="country" value="{{ old('country', $o->country) }}" maxlength="2" placeholder="RO" style="max-width:6rem"></div>
</div>
<div class="field"><label for="o-service">Serviciu solicitat</label><select class="select" id="o-service" name="service_key"><option value="">Nespecificat</option>@foreach (\App\Models\QuoteRequest::PROCESSES as $k => $l)<option value="{{ $k }}" @selected(old('service_key', $o->service_key) === $k)>{{ $l }}</option>@endforeach</select></div>
<fieldset class="crm-fieldset"><legend>Valori (completate doar de personal)</legend>
    <p class="hint">Platforma nu calculează și nu propune nicio valoare. Lăsați gol ce nu se cunoaște încă.</p>
    <div class="grid-2">
        <div class="field"><label for="o-est">Valoare estimată</label><input class="input" type="number" step="0.01" min="0" id="o-est" name="estimated_value" value="{{ old('estimated_value', $o->estimated_value) }}" inputmode="decimal"></div>
        <div class="field"><label for="o-cur">Monedă</label><select class="select" id="o-cur" name="currency"><option value="">—</option>@foreach (Concerns::CURRENCIES as $c)<option value="{{ $c }}" @selected(old('currency', $o->currency) === $c)>{{ $c }}</option>@endforeach</select></div>
        <div class="field"><label for="o-off">Valoare ofertată</label><input class="input" type="number" step="0.01" min="0" id="o-off" name="offered_value" value="{{ old('offered_value', $o->offered_value) }}" inputmode="decimal"></div>
        <div class="field"><label for="o-acc">Valoare acceptată</label><input class="input" type="number" step="0.01" min="0" id="o-acc" name="accepted_value" value="{{ old('accepted_value', $o->accepted_value) }}" inputmode="decimal"></div>
    </div>
</fieldset>

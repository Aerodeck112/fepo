{{-- Istoric: note interne, comunicare consemnată, schimbări de etapă. Variabile: $subject --}}
@php $canManage = auth()->user()->can_('crm.manage'); $sid = $subject->crmKey().'-'.$subject->getKey(); @endphp
<div class="panel" id="istoric"><h2>Istoric, note și comunicare</h2>
    @if ($canManage)
    <form method="post" action="{{ route('admin.crm.activities.store') }}" class="crm-inline-form">@csrf
        <input type="hidden" name="subject_type" value="{{ $subject->crmKey() }}"><input type="hidden" name="subject_id" value="{{ $subject->getKey() }}">
        <div class="grid-2">
            <div class="field"><label for="act-type-{{ $sid }}">Tip</label><select class="select" id="act-type-{{ $sid }}" name="type">@foreach (\App\Models\Crm\CrmActivity::MANUAL as $t)<option value="{{ $t }}" @selected(old('type') === $t)>{{ \App\Models\Crm\CrmActivity::TYPES[$t] }}</option>@endforeach</select></div>
            <div class="field"><label for="act-when-{{ $sid }}">Când (opțional)</label><input class="input" type="datetime-local" id="act-when-{{ $sid }}" name="happened_at" value="{{ old('happened_at') }}"><p class="hint">Gol = acum.</p></div>
        </div>
        <div class="field"><label for="act-body-{{ $sid }}">Conținut</label><textarea class="textarea" id="act-body-{{ $sid }}" name="body" rows="3" required maxlength="6000">{{ old('body') }}</textarea><p class="hint">Vizibil doar în panou. Apelul, emailul și întâlnirea se consemnează aici; platforma nu trimite nimic clientului.</p></div>
        <button class="btn btn--line btn--sm" type="submit">Adaugă în istoric</button>
    </form>
    @endif
    @if ($subject->activities->isEmpty())<p class="muted">Nicio activitate încă.</p>@else
    <ol class="timeline">
        @foreach ($subject->activities as $a)
        <li class="timeline__item timeline__item--{{ $a->type }}">
            <p class="small muted"><span class="tag">{{ $a->typeLabel() }}</span> {{ $a->happened_at?->format('d.m.Y H:i') }}{{ $a->user ? ' · '.$a->user->name : '' }}</p>
            <p class="pre">{{ $a->body }}</p>
        </li>
        @endforeach
    </ol>
    @endif
</div>

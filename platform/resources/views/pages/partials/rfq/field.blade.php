{{-- Un câmp de text al configuratorului RFQ. Parametri: name, label, [type, required, optional, hint, max, autocomplete, inputmode, rows, wide, attrs] --}}
@php
    $id = 'rfq-'.str_replace('_', '-', $name);
    $has = $bag->has($name);
    $describedby = trim((! empty($hint) ? $id.'-hint ' : '').$id.'-err');
    $rows = $rows ?? null;
@endphp
<div class="rfq-field @if (! empty($wide)) rfq-field--wide @endif @if ($has) has-error @endif" data-field="{{ $name }}">
    <label class="rfq-label" for="{{ $id }}">{{ $label }}@if (! empty($required)) <span class="rfq-req" aria-hidden="true">*</span>@elseif (! empty($optional)) <span class="rfq-opt">{{ __('opțional') }}</span>@endif</label>
    @if (! empty($hint))<p class="rfq-hint" id="{{ $id }}-hint">{{ $hint }}</p>@endif
    @if ($rows)
        <textarea class="rfq-input rfq-input--area" id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" maxlength="{{ $max ?? 4000 }}" aria-describedby="{{ $describedby }}" @if (! empty($required)) required aria-required="true" @endif @if ($has) aria-invalid="true" @endif {!! $attrs ?? '' !!}>{{ old($name) }}</textarea>
    @else
        <input class="rfq-input" id="{{ $id }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" maxlength="{{ $max ?? 190 }}" value="{{ old($name, $default ?? '') }}" aria-describedby="{{ $describedby }}"
            @if (! empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif @if (! empty($inputmode)) inputmode="{{ $inputmode }}" @endif
            @if (! empty($required)) required aria-required="true" @endif @if ($has) aria-invalid="true" @endif {!! $attrs ?? '' !!}>
    @endif
    <p class="rfq-err" id="{{ $id }}-err" data-err @if (! $has) hidden @endif>{{ $has ? $bag->first($name) : '' }}</p>
</div>

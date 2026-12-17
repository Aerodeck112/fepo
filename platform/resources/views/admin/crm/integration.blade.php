@extends('admin.layout')
@section('title', 'Integrare grup (API)')
@section('content')
<div class="page-title"><div><h1>Integrare grup (API)</h1><p>Punct de citire pentru celelalte companii din grup. Dezactivat implicit.</p></div>
<span class="tag {{ $enabled ? 'tag--ok' : '' }}" style="font-size:1rem">{{ $enabled ? 'Activ' : 'Dezactivat' }}</span></div>
@if (session('crm_api_token'))
<div class="panel panel--warn"><h2>Cheia nouă</h2><p>Copiați-o acum: nu mai poate fi afișată ulterior (se păstrează doar amprenta ei).</p>
    <p><code class="crm-token">{{ session('crm_api_token') }}</code> <button class="btn btn--line btn--sm" type="button" data-copy="{{ session('crm_api_token') }}">Copiază</button></p></div>
@endif
<div class="panel"><h2>Ce oferă</h2>
    <p><code>GET {{ url('/api/crm/v1/summary') }}</code> cu antetul <code>Authorization: Bearer &lt;cheie&gt;</code>.</p>
    <p>Răspunsul conține <strong>doar numărul de oportunități pe fiecare etapă</strong>. Nu conține nume de companii, persoane, valori sau fișiere. Platforma nu trimite niciodată date din proprie inițiativă către alte companii.</p>
    <dl class="kv">
        <dt>Stare</dt><dd>{{ $enabled ? 'Activ' : 'Dezactivat' }}</dd>
        <dt>Cheie</dt><dd>{{ $hasToken ? 'generată'.($rotatedAt ? ' la '.\Illuminate\Support\Carbon::parse($rotatedAt)->format('d.m.Y H:i') : '') : 'nu există' }}</dd>
        <dt>Limită</dt><dd>30 de cereri pe minut</dd>
    </dl>
</div>
<div class="panel"><h2>Administrare</h2>
    <p class="hint">Aceste acțiuni cer reconfirmarea parolei și sunt trecute în jurnalul de audit.</p>
    <div class="btn-row">
        <form method="post" action="{{ route('admin.crm.integration.update') }}">@csrf<input type="hidden" name="action" value="{{ $enabled ? 'disable' : 'enable' }}"><button class="btn {{ $enabled ? 'btn--danger' : '' }}" type="submit">{{ $enabled ? 'Dezactivează API-ul' : 'Activează API-ul' }}</button></form>
        <form method="post" action="{{ route('admin.crm.integration.update') }}" @if ($hasToken) data-confirm="Cheia actuală nu va mai funcționa. Generați una nouă?" @endif>@csrf<input type="hidden" name="action" value="token"><button class="btn btn--line" type="submit">{{ $hasToken ? 'Generează o cheie nouă' : 'Generează cheia' }}</button></form>
    </div>
</div>
@endsection

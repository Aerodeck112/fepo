@extends('admin.layout')
@section('title', 'Oportunitate nouă')
@section('content')
@php $o = new \App\Models\Crm\CrmOpportunity(['company_id' => $companyId, 'assignee_id' => auth()->id(), 'priority' => 'normala']); @endphp
<div class="page-title"><div><p><a href="{{ route('admin.crm.opportunities.index') }}">Oportunități</a></p><h1>Oportunitate nouă</h1><p>Intră în etapa „Cerere nouă”. Cererile din site apar aici automat.</p></div></div>
<form class="panel" method="post" action="{{ route('admin.crm.opportunities.store') }}" style="max-width:860px">@csrf
    @include('admin.crm.opportunities._fields')
    <div class="btn-row"><button class="btn" type="submit">Salvează</button><a class="btn btn--line" href="{{ route('admin.crm.opportunities.index') }}">Renunță</a></div>
</form>
@endsection

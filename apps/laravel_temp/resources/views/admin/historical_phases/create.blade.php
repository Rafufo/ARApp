@extends('admin.layout')
@section('title', 'Nuova fase storica')
@section('content')
@php $breadcrumbs = [['label'=>'Fasi storiche','url'=>route('admin.historical-phases.index')],['label'=>'Nuova fase']]; @endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuova fase storica</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Aggiungi un periodo cronologico al sito</p>
</div>
<form method="POST" action="{{ route('admin.historical-phases.store') }}">
    @csrf
    @include('admin.historical_phases._form')
</form>
@endsection

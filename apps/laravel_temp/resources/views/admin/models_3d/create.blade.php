@extends('admin.layout')
@section('title', 'Nuovo modello 3D')
@section('content')
@php $breadcrumbs = [['label'=>'Modelli 3D','url'=>route('admin.models-3d.index')],['label'=>'Nuovo modello']]; @endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuovo modello 3D</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Carica un modello per la realtà aumentata</p>
</div>
<form method="POST" action="{{ route('admin.models-3d.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.models_3d._form')
</form>
@endsection

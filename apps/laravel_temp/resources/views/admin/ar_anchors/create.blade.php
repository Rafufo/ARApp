@extends('admin.layout')
@section('title', 'Nuovo ancoraggio AR')
@section('content')
@php $breadcrumbs = [['label'=>'Ancoraggi AR','url'=>route('admin.ar-anchors.index')],['label'=>'Nuovo ancoraggio']]; @endphp

<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuovo ancoraggio AR</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Configura il punto di ancoraggio per il modello 3D</p>
</div>

<form method="POST" action="{{ route('admin.ar-anchors.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.ar_anchors._form')
</form>
@endsection

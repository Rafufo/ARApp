@extends('admin.layout')
@section('title', 'Nuovo hotspot')
@section('content')
@php $breadcrumbs = [['label'=>'Hotspot','url'=>route('admin.hotspots.index')],['label'=>'Nuovo hotspot']]; @endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuovo hotspot</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Aggiungi un punto informativo al modello 3D</p>
</div>
<form method="POST" action="{{ route('admin.hotspots.store') }}">
    @csrf
    @include('admin.hotspots._form')
</form>
@endsection

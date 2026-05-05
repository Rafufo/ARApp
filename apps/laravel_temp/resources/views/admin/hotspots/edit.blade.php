@extends('admin.layout')
@section('title', 'Modifica — '.$hotspot->title)
@section('content')
@php
    $breadcrumbs = [['label'=>'Hotspot','url'=>route('admin.hotspots.index')],['label'=>$hotspot->title]];
@endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Modifica — {{ $hotspot->title }}</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">{{ $hotspot->site->name ?? '' }}</p>
</div>
<form method="POST" action="{{ route('admin.hotspots.update', $hotspot->id) }}">
    @csrf @method('PUT')
    @include('admin.hotspots._form')
</form>
@endsection

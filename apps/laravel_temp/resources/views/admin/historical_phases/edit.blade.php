@extends('admin.layout')
@section('title', 'Modifica — '.$historicalPhase->title)
@section('content')
@php
    $phase = $historicalPhase;
    $breadcrumbs = [['label'=>'Fasi storiche','url'=>route('admin.historical-phases.index')],['label'=>$phase->title]];
@endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Modifica — {{ $phase->title }}</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">{{ $phase->site->name ?? '' }}</p>
</div>
<form method="POST" action="{{ route('admin.historical-phases.update', $phase->id) }}">
    @csrf @method('PUT')
    @include('admin.historical_phases._form')
</form>
@endsection

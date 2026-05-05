@extends('admin.layout')
@section('title', 'Modifica — '.($model3d->title ?? $model->title ?? ''))
@section('content')
@php
    $model3d = $model3d ?? $model;
    $breadcrumbs = [['label'=>'Modelli 3D','url'=>route('admin.models-3d.index')],['label'=>$model3d->title]];
@endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Modifica — {{ $model3d->title }}</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">{{ $model3d->site->name ?? '' }}</p>
</div>
<form method="POST" action="{{ route('admin.models-3d.update', $model3d->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.models_3d._form')
</form>
@endsection

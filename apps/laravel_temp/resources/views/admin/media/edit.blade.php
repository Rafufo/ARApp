@extends('admin.layout')
@section('title', 'Modifica — '.($medium->title ?? basename($medium->file_path ?? '')))
@section('content')
@php
    $breadcrumbs = [['label'=>'Media','url'=>route('admin.media.index')],['label'=>$medium->title ?? basename($medium->file_path ?? 'media')]];
@endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Modifica — {{ $medium->title ?? basename($medium->file_path ?? '') }}</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">{{ $medium->site->name ?? '' }}</p>
</div>
<form method="POST" action="{{ route('admin.media.update', $medium->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.media._form')
</form>
@endsection

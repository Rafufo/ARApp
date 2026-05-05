@extends('admin.layout')
@section('title', 'Modifica — '.$arAnchor->name)
@section('content')
@php
    $anchor = $arAnchor;
    $breadcrumbs = [['label'=>'Ancoraggi AR','url'=>route('admin.ar-anchors.index')],['label'=>$anchor->name]];
@endphp

<div class="mb-4">
    <h4 class="fw-bold mb-0">Modifica — {{ $anchor->name }}</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">{{ $anchor->site->name ?? '' }} · {{ $anchor->anchor_type }}</p>
</div>

<form method="POST" action="{{ route('admin.ar-anchors.update', $anchor->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.ar_anchors._form')
</form>
@endsection

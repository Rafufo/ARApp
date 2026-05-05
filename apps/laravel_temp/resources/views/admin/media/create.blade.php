@extends('admin.layout')
@section('title', 'Nuovo media')
@section('content')
@php $breadcrumbs = [['label'=>'Media','url'=>route('admin.media.index')],['label'=>'Nuovo media']]; @endphp
<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuovo media</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Carica un file multimediale</p>
</div>
<form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.media._form')
</form>
@endsection

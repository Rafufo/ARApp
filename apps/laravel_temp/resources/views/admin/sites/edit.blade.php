@extends('admin.layout')
@section('title', 'Modifica — '.$site->name)
@section('content')
@php $breadcrumbs = [['label'=>'Siti culturali','url'=>route('admin.sites.index')],['label'=>$site->name]]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Modifica — {{ $site->name }}</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Aggiorna le informazioni del sito</p>
    </div>
    <a href="{{ route('admin.sites.mobile-preview', $site) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-phone me-1"></i> Anteprima App
    </a>
</div>

<form method="POST" action="{{ route('admin.sites.update', $site) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.sites._form')
</form>
@endsection

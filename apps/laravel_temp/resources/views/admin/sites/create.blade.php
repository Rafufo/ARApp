@extends('admin.layout')
@section('title', 'Nuovo sito')
@section('content')
@php $breadcrumbs = [['label'=>'Siti culturali','url'=>route('admin.sites.index')],['label'=>'Nuovo sito']]; @endphp

<div class="mb-4">
    <h4 class="fw-bold mb-0">Nuovo sito culturale</h4>
    <p class="text-muted mb-0" style="font-size:.875rem">Inserisci le informazioni del bene culturale</p>
</div>

<form method="POST" action="{{ route('admin.sites.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.sites._form')
</form>
@endsection

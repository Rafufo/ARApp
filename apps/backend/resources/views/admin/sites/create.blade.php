@extends('admin.layout')
@section('content')
<h2>Nuovo Sito</h2>
<form method="POST" action="{{ route('admin.sites.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nome *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="col-md-6"><label class="form-label">Slug *</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}"></div>
        <div class="col-12"><label class="form-label">Descrizione breve</label>
            <textarea name="short_description" class="form-control" rows="2">{{ old('short_description') }}</textarea></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea></div>
        <div class="col-12"><label class="form-label">Note storiche</label>
            <textarea name="historical_notes" class="form-control" rows="3">{{ old('historical_notes') }}</textarea></div>
        <div class="col-md-6"><label class="form-label">Indirizzo</label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}"></div>
        <div class="col-md-3"><label class="form-label">Città</label>
            <input type="text" name="city" class="form-control" value="{{ old('city') }}"></div>
        <div class="col-md-3"><label class="form-label">Provincia</label>
            <input type="text" name="province" class="form-control" value="{{ old('province') }}"></div>
        <div class="col-md-3"><label class="form-label">Regione</label>
            <input type="text" name="region" class="form-control" value="{{ old('region') }}"></div>
        <div class="col-md-3"><label class="form-label">Nazione</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', 'Italia') }}"></div>
        <div class="col-md-4"><label class="form-label">Latitudine</label>
            <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude') }}"></div>
        <div class="col-md-4"><label class="form-label">Longitudine</label>
            <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude') }}"></div>
        <div class="col-md-4"><label class="form-label">Altitudine</label>
            <input type="number" step="0.01" name="altitude" class="form-control" value="{{ old('altitude') }}"></div>
        <div class="col-md-4"><label class="form-label">Immagine copertina</label>
            <input type="file" name="cover_image" class="form-control" accept="image/*"></div>
        <div class="col-md-4"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status','draft') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Salva</button>
        <a href="{{ route('admin.sites.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

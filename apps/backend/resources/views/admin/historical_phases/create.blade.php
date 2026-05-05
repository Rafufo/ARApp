@extends('admin.layout')
@section('content')
<h2>Nuova Fase Storica</h2>
<form method="POST" action="{{ route('admin.historical-phases.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Sito *</label>
            <select name="site_id" class="form-select" required>
                <option value="">— seleziona —</option>
                @foreach($sites as $id => $name)<option value="{{ $id }}" {{ old('site_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-6"><label class="form-label">Titolo *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
        <div class="col-md-4"><label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}"></div>
        <div class="col-md-4"><label class="form-label">Etichetta periodo</label>
            <input type="text" name="period_label" class="form-control" value="{{ old('period_label') }}"></div>
        <div class="col-md-2"><label class="form-label">Anno da</label>
            <input type="number" name="year_from" class="form-control" value="{{ old('year_from') }}"></div>
        <div class="col-md-2"><label class="form-label">Anno a</label>
            <input type="number" name="year_to" class="form-control" value="{{ old('year_to') }}"></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea></div>
        <div class="col-12"><label class="form-label">Fonti storiche</label>
            <textarea name="historical_sources" class="form-control" rows="2">{{ old('historical_sources') }}</textarea></div>
        <div class="col-md-3"><label class="form-label">Colore (hex)</label>
            <input type="text" name="color" class="form-control" value="{{ old('color') }}" placeholder="#3498db"></div>
        <div class="col-md-3"><label class="form-label">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status','draft') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Salva</button>
        <a href="{{ route('admin.historical-phases.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

@extends('admin.layout')
@section('content')
<h2>Nuovo Hotspot</h2>
<form method="POST" action="{{ route('admin.hotspots.store') }}">
    @csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Sito *</label>
            <select name="site_id" class="form-select" required>
                <option value="">— seleziona —</option>
                @foreach($sites as $id => $name)<option value="{{ $id }}" {{ old('site_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Fase storica</label>
            <select name="historical_phase_id" class="form-select">
                <option value="">— nessuna —</option>
                @foreach($phases as $id => $name)<option value="{{ $id }}" {{ old('historical_phase_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Modello 3D</label>
            <select name="model_3d_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($models as $id => $name)<option value="{{ $id }}" {{ old('model_3d_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-8"><label class="form-label">Titolo *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
        <div class="col-md-4"><label class="form-label">Icona</label>
            <input type="text" name="icon" class="form-control" value="{{ old('icon') }}"></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Position X</label>
            <input type="number" step="0.000001" name="position_x" class="form-control" value="{{ old('position_x', 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Position Y</label>
            <input type="number" step="0.000001" name="position_y" class="form-control" value="{{ old('position_y', 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Position Z</label>
            <input type="number" step="0.000001" name="position_z" class="form-control" value="{{ old('position_z', 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Media type</label>
            <input type="text" name="media_type" class="form-control" value="{{ old('media_type') }}" placeholder="image, video, audio…"></div>
        <div class="col-md-8"><label class="form-label">Media URL</label>
            <input type="text" name="media_url" class="form-control" value="{{ old('media_url') }}"></div>
        <div class="col-md-3"><label class="form-label">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status','draft') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-2">
            <div class="form-check mt-4">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label">Attivo</label>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Salva</button>
        <a href="{{ route('admin.hotspots.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

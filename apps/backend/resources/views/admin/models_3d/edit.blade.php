@extends('admin.layout')
@section('content')
<h2>Modifica Modello 3D: {{ $model->title }}</h2>
<form method="POST" action="{{ route('admin.models-3d.update', $model) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Sito *</label>
            <select name="site_id" class="form-select" required>
                @foreach($sites as $id => $name)<option value="{{ $id }}" {{ old('site_id', $model->site_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-6"><label class="form-label">Fase storica</label>
            <select name="historical_phase_id" class="form-select">
                <option value="">— nessuna —</option>
                @foreach($phases as $id => $name)<option value="{{ $id }}" {{ old('historical_phase_id', $model->historical_phase_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-8"><label class="form-label">Titolo *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $model->title) }}" required></div>
        <div class="col-md-4"><label class="form-label">Versione</label>
            <input type="text" name="version" class="form-control" value="{{ old('version', $model->version) }}"></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $model->description) }}</textarea></div>
        <div class="col-md-4">
            <label class="form-label">File GLB</label>
            @if($model->file_glb)<small class="text-muted d-block">Attuale: {{ basename($model->file_glb) }}</small>@endif
            <input type="file" name="file_glb" class="form-control" accept=".glb,.gltf,.zip">
        </div>
        <div class="col-md-4">
            <label class="form-label">File USDZ</label>
            @if($model->file_usdz)<small class="text-muted d-block">Attuale: {{ basename($model->file_usdz) }}</small>@endif
            <input type="file" name="file_usdz" class="form-control" accept=".usdz,.zip">
        </div>
        <div class="col-md-4">
            <label class="form-label">Thumbnail</label>
            @if($model->thumbnail_url)<img src="{{ $model->thumbnail_url }}" style="max-height:60px" class="d-block mb-1">@endif
            <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>
        <div class="col-md-3"><label class="form-label">Scale X</label>
            <input type="number" step="0.000001" name="scale_x" class="form-control" value="{{ old('scale_x', $model->scale_x) }}"></div>
        <div class="col-md-3"><label class="form-label">Scale Y</label>
            <input type="number" step="0.000001" name="scale_y" class="form-control" value="{{ old('scale_y', $model->scale_y) }}"></div>
        <div class="col-md-3"><label class="form-label">Scale Z</label>
            <input type="number" step="0.000001" name="scale_z" class="form-control" value="{{ old('scale_z', $model->scale_z) }}"></div>
        <div class="col-md-3"><label class="form-label">Opacità default</label>
            <input type="number" step="0.01" min="0" max="1" name="default_opacity" class="form-control" value="{{ old('default_opacity', $model->default_opacity) }}"></div>
        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="mobile_optimized" class="form-check-input" value="1" {{ old('mobile_optimized', $model->mobile_optimized) ? 'checked' : '' }}>
                <label class="form-check-label">Mobile optimized</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="draco_compressed" class="form-check-input" value="1" {{ old('draco_compressed', $model->draco_compressed) ? 'checked' : '' }}>
                <label class="form-check-label">Draco compressed</label>
            </div>
        </div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status', $model->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-3">
            <div class="form-check mt-4">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $model->is_active) ? 'checked' : '' }}>
                <label class="form-check-label">Attivo</label>
            </div>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Aggiorna</button>
        <a href="{{ route('admin.models-3d.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

@extends('admin.layout')
@section('content')
<h2>Nuovo Ancoraggio AR</h2>
<form method="POST" action="{{ route('admin.ar-anchors.store') }}" enctype="multipart/form-data">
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
        <div class="col-md-6"><label class="form-label">Nome *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="col-md-6"><label class="form-label">Tipo ancora *</label>
            <select name="anchor_type" class="form-select" required>
                @foreach(['image_marker','object_marker','geospatial','manual_alignment','plane_anchor','qr_marker','vps'] as $t)
                <option value="{{ $t }}" {{ old('anchor_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Provider</label>
            <input type="text" name="provider" class="form-control" value="{{ old('provider') }}"></div>
        <div class="col-md-4"><label class="form-label">QR Value</label>
            <input type="text" name="qr_value" class="form-control" value="{{ old('qr_value') }}"></div>
        <div class="col-md-4"><label class="form-label">Marker image</label>
            <input type="file" name="marker_image" class="form-control" accept="image/*"></div>
        <div class="col-md-3"><label class="form-label">Marker W (m)</label>
            <input type="number" step="0.0001" name="marker_width" class="form-control" value="{{ old('marker_width') }}"></div>
        <div class="col-md-3"><label class="form-label">Marker H (m)</label>
            <input type="number" step="0.0001" name="marker_height" class="form-control" value="{{ old('marker_height') }}"></div>
        <div class="col-md-3"><label class="form-label">Latitudine</label>
            <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude') }}"></div>
        <div class="col-md-3"><label class="form-label">Longitudine</label>
            <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude') }}"></div>
        @foreach(['position_x','position_y','position_z','rotation_x','rotation_y','rotation_z','scale_x','scale_y','scale_z'] as $f)
        <div class="col-md-4"><label class="form-label">{{ ucfirst(str_replace('_',' ',$f)) }}</label>
            <input type="number" step="0.000001" name="{{ $f }}" class="form-control" value="{{ old($f, str_starts_with($f,'scale') ? 1 : 0) }}"></div>
        @endforeach
        <div class="col-md-4"><label class="form-label">Status</label>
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
        <div class="col-12"><label class="form-label">Note</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea></div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Salva</button>
        <a href="{{ route('admin.ar-anchors.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

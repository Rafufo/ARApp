@extends('admin.layout')
@section('content')
<h2>Modifica Media: {{ $medium->title ?? basename($medium->file_path) }}</h2>
<form method="POST" action="{{ route('admin.media.update', $medium) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Sito</label>
            <select name="site_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($sites as $id => $name)<option value="{{ $id }}" {{ old('site_id', $medium->site_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Fase storica</label>
            <select name="historical_phase_id" class="form-select">
                <option value="">— nessuna —</option>
                @foreach($phases as $id => $name)<option value="{{ $id }}" {{ old('historical_phase_id', $medium->historical_phase_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Modello 3D</label>
            <select name="model_3d_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($models as $id => $name)<option value="{{ $id }}" {{ old('model_3d_id', $medium->model_3d_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Hotspot</label>
            <select name="hotspot_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($hotspots as $id => $name)<option value="{{ $id }}" {{ old('hotspot_id', $medium->hotspot_id) == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Tipo *</label>
            <select name="type" class="form-select" required>
                @foreach(['image','audio','video','document','archive_photo','historical_map','texture','other'] as $t)
                <option value="{{ $t }}" {{ old('type', $medium->type) === $t ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$t)) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-8"><label class="form-label">Titolo</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $medium->title) }}"></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $medium->description) }}</textarea></div>
        <div class="col-md-8">
            <label class="form-label">Sostituisci file</label>
            <small class="text-muted d-block">Attuale: {{ $medium->file_path }}</small>
            <input type="file" name="file" class="form-control">
        </div>
        <div class="col-md-2"><label class="form-label">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $medium->sort_order) }}"></div>
        <div class="col-md-2"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status', $medium->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Aggiorna</button>
        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

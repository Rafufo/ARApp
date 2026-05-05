@extends('admin.layout')
@section('content')
<h2>Nuovo Media</h2>
<form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Sito</label>
            <select name="site_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($sites as $id => $name)<option value="{{ $id }}" {{ old('site_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Fase storica</label>
            <select name="historical_phase_id" class="form-select">
                <option value="">— nessuna —</option>
                @foreach($phases as $id => $name)<option value="{{ $id }}" {{ old('historical_phase_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Modello 3D</label>
            <select name="model_3d_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($models as $id => $name)<option value="{{ $id }}" {{ old('model_3d_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label">Hotspot</label>
            <select name="hotspot_id" class="form-select">
                <option value="">— nessuno —</option>
                @foreach($hotspots as $id => $name)<option value="{{ $id }}" {{ old('hotspot_id') == $id ? 'selected' : '' }}>{{ $name }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Tipo *</label>
            <select name="type" class="form-select" required>
                @foreach(['image','audio','video','document','archive_photo','historical_map','texture','other'] as $t)
                <option value="{{ $t }}" {{ old('type') === $t ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$t)) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-8"><label class="form-label">Titolo</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}"></div>
        <div class="col-12"><label class="form-label">Descrizione</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea></div>
        <div class="col-md-8"><label class="form-label">File *</label>
            <input type="file" name="file" class="form-control" required></div>
        <div class="col-md-2"><label class="form-label">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}"></div>
        <div class="col-md-2"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" {{ old('status','draft') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select></div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Carica</button>
        <a href="{{ route('admin.media.index') }}" class="btn btn-secondary">Annulla</a>
    </div>
</form>
@endsection

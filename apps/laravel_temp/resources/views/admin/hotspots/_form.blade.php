@php $isEdit = isset($hotspot) && $hotspot->exists; @endphp
<div class="row g-4">
<div class="col-lg-8">

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-info-circle me-1"></i> Dati base</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sito *</label>
                <select name="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                    <option value="">— seleziona —</option>
                    @foreach($sites as $id => $name)
                    <option value="{{ $id }}" {{ old('site_id', $hotspot->site_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fase storica</label>
                <select name="historical_phase_id" class="form-select">
                    <option value="">— nessuna —</option>
                    @foreach($phases as $id => $name)
                    <option value="{{ $id }}" {{ old('historical_phase_id', $hotspot->historical_phase_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Modello 3D</label>
                <select name="model_3d_id" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach($models as $id => $name)
                    <option value="{{ $id }}" {{ old('model_3d_id', $hotspot->model_3d_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Titolo *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $hotspot->title ?? '') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Icona</label>
                <input type="text" name="icon" class="form-control"
                       value="{{ old('icon', $hotspot->icon ?? '') }}"
                       placeholder="bi bi-info-circle">
                <div class="form-text">Classe Bootstrap Icon</div>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Descrizione</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $hotspot->description ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-pin-map me-1"></i> Posizione 3D</div>
    <div class="section-body">
        <p class="text-muted mb-3" style="font-size:.8rem">
            <i class="bi bi-info-circle me-1"></i>
            Coordinate locali rispetto al modello 3D.
        </p>
        <div class="row g-3">
            @foreach(['position_x'=>'X','position_y'=>'Y','position_z'=>'Z'] as $f => $axis)
            <div class="col-md-4">
                <label class="form-label fw-semibold">Posizione {{ $axis }}</label>
                <input type="number" step="0.000001" name="{{ $f }}" class="form-control"
                       value="{{ old($f, $hotspot->$f ?? 0) }}">
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-play-circle me-1"></i> Media</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tipo media</label>
                <select name="media_type" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach(['image'=>'Immagine','video'=>'Video','audio'=>'Audio','document'=>'Documento'] as $val => $lbl)
                    <option value="{{ $val }}" {{ old('media_type', $hotspot->media_type ?? '') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Media URL</label>
                <input type="url" name="media_url" class="form-control"
                       value="{{ old('media_url', $hotspot->media_url ?? '') }}"
                       placeholder="https://…">
            </div>
        </div>
    </div>
</div>

</div>
<div class="col-lg-4">

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-send me-1"></i> Pubblicazione</div>
    <div class="section-body">
        <div class="mb-3">
            <label class="form-label fw-semibold">Stato</label>
            <select name="status" class="form-select">
                @foreach(['draft'=>'Bozza','published'=>'Pubblicato','archived'=>'Archiviato'] as $val => $lbl)
                <option value="{{ $val }}" {{ old('status', $hotspot->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control"
                   value="{{ old('sort_order', $hotspot->sort_order ?? 0) }}">
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $hotspot->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold">Attivo</label>
        </div>
    </div>
</div>

</div>
</div>

<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna hotspot' : 'Crea hotspot' }}
    </button>
    <a href="{{ route('admin.hotspots.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

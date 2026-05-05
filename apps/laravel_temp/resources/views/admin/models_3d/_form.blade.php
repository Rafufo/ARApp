@php $isEdit = isset($model3d) && $model3d->exists; @endphp
<div class="row g-4">
<div class="col-lg-8">

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-info-circle me-1"></i> Dati base</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Sito *</label>
                <select name="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                    <option value="">— seleziona —</option>
                    @foreach($sites as $id => $name)
                    <option value="{{ $id }}" {{ old('site_id', $model3d->site_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Fase storica</label>
                <select name="historical_phase_id" class="form-select">
                    <option value="">— nessuna —</option>
                    @foreach($phases as $id => $name)
                    <option value="{{ $id }}" {{ old('historical_phase_id', $model3d->historical_phase_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Titolo *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $model3d->title ?? '') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Versione</label>
                <input type="text" name="version" class="form-control"
                       value="{{ old('version', $model3d->version ?? '1.0.0') }}" placeholder="1.0.0">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Descrizione</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $model3d->description ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-file-earmark-code me-1"></i> File 3D</div>
    <div class="section-body">
        <p class="text-muted mb-3" style="font-size:.8rem">
            <i class="bi bi-info-circle me-1"></i>
            Formati consigliati: <strong>GLB</strong>, GLTF, USDZ. Per Unity AR usa GLB con Draco compression.
        </p>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">File GLB / GLTF</label>
                @if($isEdit && $model3d->file_glb)
                    @include('admin.partials.file-preview', ['url'=>null,'type'=>'3d','filename'=>basename($model3d->file_glb),'label'=>'File attuale'])
                @endif
                <div class="file-preview-box">
                    <input type="file" name="file_glb" class="form-control" accept=".glb,.gltf,.zip">
                    <div class="form-text">GLB consigliato — max dimensione per Android: ~50MB</div>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">File USDZ <span class="text-muted">(iOS)</span></label>
                @if($isEdit && $model3d->file_usdz)
                    @include('admin.partials.file-preview', ['url'=>null,'type'=>'3d','filename'=>basename($model3d->file_usdz),'label'=>'USDZ attuale'])
                @endif
                <div class="file-preview-box">
                    <input type="file" name="file_usdz" class="form-control" accept=".usdz,.zip">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Thumbnail</label>
                @if($isEdit && $model3d->thumbnail_url)
                    @include('admin.partials.file-preview', ['url'=>$model3d->thumbnail_url,'label'=>'Thumbnail attuale'])
                @endif
                <div class="file-preview-box">
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="mobile_optimized" value="1"
                           {{ old('mobile_optimized', $model3d->mobile_optimized ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label">Mobile optimized</label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="draco_compressed" value="1"
                           {{ old('draco_compressed', $model3d->draco_compressed ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label">Draco compressed</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-arrows-angle-expand me-1"></i> Scala e opacità</div>
    <div class="section-body">
        <div class="row g-3">
            @foreach(['scale_x'=>'Scale X','scale_y'=>'Scale Y','scale_z'=>'Scale Z'] as $f => $lbl)
            <div class="col-md-4">
                <label class="form-label fw-semibold">{{ $lbl }}</label>
                <input type="number" step="0.000001" name="{{ $f }}" class="form-control"
                       value="{{ old($f, $model3d->$f ?? 1) }}">
            </div>
            @endforeach
            <div class="col-md-4">
                <label class="form-label fw-semibold">Opacità default</label>
                <input type="number" step="0.01" min="0" max="1" name="default_opacity" class="form-control"
                       value="{{ old('default_opacity', $model3d->default_opacity ?? 1) }}">
                <div class="form-text">0 = trasparente, 1 = opaco</div>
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
                <option value="{{ $val }}" {{ old('status', $model3d->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control"
                   value="{{ old('sort_order', $model3d->sort_order ?? 0) }}">
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $model3d->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold">Attivo</label>
        </div>
    </div>
</div>

</div>
</div>

<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna modello' : 'Carica modello' }}
    </button>
    <a href="{{ route('admin.models-3d.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

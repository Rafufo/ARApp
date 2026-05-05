@php $isEdit = isset($anchor) && $anchor->exists; @endphp

<div class="row g-4">
<div class="col-lg-8">

{{-- 1. Dati generali --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-info-circle me-1"></i> Dati generali</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sito *</label>
                <select name="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                    <option value="">— seleziona —</option>
                    @foreach($sites as $id => $name)
                    <option value="{{ $id }}" {{ old('site_id', $anchor->site_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Fase storica</label>
                <select name="historical_phase_id" class="form-select">
                    <option value="">— nessuna —</option>
                    @foreach($phases as $id => $name)
                    <option value="{{ $id }}" {{ old('historical_phase_id', $anchor->historical_phase_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Modello 3D</label>
                <select name="model_3d_id" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach($models as $id => $name)
                    <option value="{{ $id }}" {{ old('model_3d_id', $anchor->model_3d_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Nome ancoraggio *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $anchor->name ?? '') }}" required
                       placeholder="es. Facciata principale — marker A">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Note</label>
                <textarea name="notes" class="form-control" rows="2"
                          placeholder="Note di calibrazione, istruzioni per l'operatore...">{{ old('notes', $anchor->notes ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- 2. Tipo ancoraggio --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-crosshair me-1"></i> Tipo ancoraggio</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tipo *</label>
                <select name="anchor_type" class="form-select @error('anchor_type') is-invalid @enderror" required>
                    @foreach(['image_marker'=>'Image Marker','object_marker'=>'Object Marker','geospatial'=>'Geospatial','manual_alignment'=>'Manual Alignment','plane_anchor'=>'Plane Anchor','qr_marker'=>'QR Marker','vps'=>'VPS'] as $val => $lbl)
                    <option value="{{ $val }}" {{ old('anchor_type', $anchor->anchor_type ?? '') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
                @error('anchor_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Provider AR</label>
                <input type="text" name="provider" class="form-control"
                       value="{{ old('provider', $anchor->provider ?? '') }}"
                       placeholder="ARCore, ARKit, Vuforia, Immersal...">
                <div class="form-text">Libreria/SDK che gestisce questo tipo di ancoraggio</div>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">External Anchor ID</label>
                <input type="text" name="external_anchor_id" class="form-control"
                       value="{{ old('external_anchor_id', $anchor->external_anchor_id ?? '') }}"
                       placeholder="ID univoco nel sistema AR esterno">
                <div class="form-text">Usato da Immersal, Google Cloud Anchors, o sistemi VPS personalizzati</div>
            </div>
        </div>
    </div>
</div>

{{-- 4. Transform modello --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-arrows-move me-1"></i> Transform modello 3D</div>
    <div class="section-body">
        <p class="text-muted mb-3" style="font-size:.8rem">
            <i class="bi bi-info-circle me-1"></i>
            Questi valori determinano come il modello 3D viene sovrapposto al bene reale. Calibrare dall'app con la modalità calibrazione.
        </p>
        <div class="row g-3">
            @foreach(['Position'=>['position_x','position_y','position_z'],'Rotation'=>['rotation_x','rotation_y','rotation_z'],'Scale'=>['scale_x','scale_y','scale_z']] as $group => $fields)
            <div class="col-12">
                <label class="form-label fw-semibold text-muted" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em">{{ $group }}</label>
            </div>
            @foreach($fields as $f)
            @php $axis = strtoupper(substr($f, -1)); $default = str_starts_with($f,'scale') ? 1 : 0; @endphp
            <div class="col-md-4">
                <label class="form-label">{{ $group }} {{ $axis }}</label>
                <div class="input-group">
                    <span class="input-group-text" style="min-width:2rem;justify-content:center;background:#f8fafc;font-weight:700;color:#64748b">{{ $axis }}</span>
                    <input type="number" step="0.000001" name="{{ $f }}" class="form-control"
                           value="{{ old($f, $anchor->$f ?? $default) }}">
                </div>
            </div>
            @endforeach
            @endforeach
        </div>
    </div>
</div>

</div>
<div class="col-lg-4">

{{-- 3. Coordinate geografiche --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-geo-alt me-1"></i> Coordinate geografiche</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-semibold">Latitudine</label>
                <input type="number" step="0.0000001" name="latitude" class="form-control"
                       value="{{ old('latitude', $anchor->latitude ?? '') }}" placeholder="41.9028">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Longitudine</label>
                <input type="number" step="0.0000001" name="longitude" class="form-control"
                       value="{{ old('longitude', $anchor->longitude ?? '') }}" placeholder="12.4964">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Altitudine (m)</label>
                <input type="number" step="0.01" name="altitude" class="form-control"
                       value="{{ old('altitude', $anchor->altitude ?? '') }}">
                <div class="form-text">Usata per ancoraggi geospatial/VPS</div>
            </div>
        </div>
    </div>
</div>

{{-- 5. Marker / QR --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-image me-1"></i> Marker / QR / Object</div>
    <div class="section-body">
        @if($isEdit && $anchor->marker_image_url)
            @include('admin.partials.file-preview', ['url'=>$anchor->marker_image_url,'label'=>'Marker attuale'])
        @endif
        <div class="mb-3">
            <label class="form-label fw-semibold">Immagine marker</label>
            <div class="file-preview-box">
                <input type="file" name="marker_image" class="form-control" accept="image/*">
                <div class="form-text">PNG consigliato — alta qualità per riconoscimento ottimale</div>
            </div>
        </div>
        <div class="row g-2">
            <div class="col-6">
                <label class="form-label fw-semibold">Larghezza (m)</label>
                <input type="number" step="0.0001" name="marker_width" class="form-control"
                       value="{{ old('marker_width', $anchor->marker_width ?? '') }}" placeholder="0.2100">
            </div>
            <div class="col-6">
                <label class="form-label fw-semibold">Altezza (m)</label>
                <input type="number" step="0.0001" name="marker_height" class="form-control"
                       value="{{ old('marker_height', $anchor->marker_height ?? '') }}" placeholder="0.1500">
            </div>
        </div>
        <div class="mt-3">
            <label class="form-label fw-semibold">Valore QR</label>
            <input type="text" name="qr_value" class="form-control"
                   value="{{ old('qr_value', $anchor->qr_value ?? '') }}"
                   placeholder="Stringa codificata nel QR code">
        </div>
    </div>
</div>

{{-- 7. Stato --}}
<div class="form-section-card">
    <div class="section-header"><i class="bi bi-send me-1"></i> Pubblicazione</div>
    <div class="section-body">
        <div class="mb-3">
            <label class="form-label fw-semibold">Stato</label>
            <select name="status" class="form-select">
                @foreach(['draft'=>'Bozza','published'=>'Pubblicato','archived'=>'Archiviato'] as $val => $lbl)
                <option value="{{ $val }}" {{ old('status', $anchor->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                   {{ old('is_active', $anchor->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="isActive">Attivo</label>
        </div>
        <div class="form-text">Solo gli ancoraggi attivi e pubblicati vengono caricati dall'app.</div>
    </div>
</div>

</div>
</div>

<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna ancoraggio' : 'Crea ancoraggio' }}
    </button>
    <a href="{{ route('admin.ar-anchors.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

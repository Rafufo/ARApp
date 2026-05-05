@php $isEdit = isset($medium) && $medium->exists; @endphp
<div class="row g-4">
<div class="col-lg-8">

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-link-45deg me-1"></i> Associazione</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Sito</label>
                <select name="site_id" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach($sites as $id => $name)
                    <option value="{{ $id }}" {{ old('site_id', $medium->site_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Fase storica</label>
                <select name="historical_phase_id" class="form-select">
                    <option value="">— nessuna —</option>
                    @foreach($phases as $id => $name)
                    <option value="{{ $id }}" {{ old('historical_phase_id', $medium->historical_phase_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Modello 3D</label>
                <select name="model_3d_id" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach($models as $id => $name)
                    <option value="{{ $id }}" {{ old('model_3d_id', $medium->model_3d_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hotspot</label>
                <select name="hotspot_id" class="form-select">
                    <option value="">— nessuno —</option>
                    @foreach($hotspots as $id => $name)
                    <option value="{{ $id }}" {{ old('hotspot_id', $medium->hotspot_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-file-earmark me-1"></i> File e metadati</div>
    <div class="section-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tipo *</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    @foreach([
                        'image'         => 'Immagine',
                        'audio'         => 'Audio',
                        'video'         => 'Video',
                        'document'      => 'Documento',
                        'archive_photo' => 'Foto d\'archivio',
                        'historical_map'=> 'Mappa storica',
                        'texture'       => 'Texture',
                        'recognition'   => 'Riconoscimento AR',
                        'other'         => 'Altro',
                    ] as $val => $lbl)
                    <option value="{{ $val }}" {{ old('type', $medium->type ?? '') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Titolo</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $medium->title ?? '') }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Descrizione</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $medium->description ?? '') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">{{ $isEdit ? 'Sostituisci file' : 'File *' }}</label>
                @if($isEdit && ($medium->file_path ?? null))
                    @include('admin.partials.file-preview', [
                        'url'      => $medium->url ?? null,
                        'type'     => $medium->type ?? 'other',
                        'filename' => basename($medium->file_path),
                        'label'    => 'File attuale',
                    ])
                @endif
                <div class="file-preview-box">
                    <input type="file" name="file" class="form-control" {{ $isEdit ? '' : 'required' }}>
                </div>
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
                <option value="{{ $val }}" {{ old('status', $medium->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ordinamento</label>
            <input type="number" name="sort_order" class="form-control"
                   value="{{ old('sort_order', $medium->sort_order ?? 0) }}">
        </div>
    </div>
</div>

</div>
</div>

<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna media' : 'Carica media' }}
    </button>
    <a href="{{ route('admin.media.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

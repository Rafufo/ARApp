{{-- Shared form for sites create/edit. $site = existing model or null --}}
@php $isEdit = isset($site) && $site->exists; @endphp

<div class="row g-4">
    <div class="col-lg-8">

        {{-- 1. Informazioni base --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-info-circle me-1"></i> Informazioni base</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nome *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $site->name ?? '') }}" required
                               oninput="autoSlug(this.value)">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" id="slugField" class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $site->slug ?? '') }}">
                        <div class="form-text">Auto-generato dal nome</div>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Descrizione breve</label>
                        <textarea name="short_description" class="form-control" rows="2"
                                  placeholder="Max 200 caratteri — appare nelle card dell'app">{{ old('short_description', $site->short_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Contenuto --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-text-paragraph me-1"></i> Contenuto</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Descrizione completa</label>
                        <textarea name="description" class="form-control" rows="5">{{ old('description', $site->description ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Note storiche</label>
                        <textarea name="historical_notes" class="form-control" rows="3"
                                  placeholder="Fonti, riferimenti bibliografici, contesto storico...">{{ old('historical_notes', $site->historical_notes ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Localizzazione --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-geo-alt me-1"></i> Localizzazione</div>
            <div class="section-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Indirizzo</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $site->address ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Città</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $site->city ?? '') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Prov.</label>
                        <input type="text" name="province" class="form-control" maxlength="3" value="{{ old('province', $site->province ?? '') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Regione</label>
                        <input type="text" name="region" class="form-control" value="{{ old('region', $site->region ?? '') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Nazione</label>
                        <input type="text" name="country" class="form-control" value="{{ old('country', $site->country ?? 'Italia') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Latitudine</label>
                        <input type="number" step="0.0000001" name="latitude" class="form-control"
                               value="{{ old('latitude', $site->latitude ?? '') }}" placeholder="41.9028">
                        <div class="form-text">Gradi decimali</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Longitudine</label>
                        <input type="number" step="0.0000001" name="longitude" class="form-control"
                               value="{{ old('longitude', $site->longitude ?? '') }}" placeholder="12.4964">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Altitudine (m)</label>
                        <input type="number" step="0.01" name="altitude" class="form-control"
                               value="{{ old('altitude', $site->altitude ?? '') }}">
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="col-lg-4">

        {{-- 4. Copertina --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-image me-1"></i> Copertina</div>
            <div class="section-body">
                @if($isEdit && $site->cover_image_url)
                    @include('admin.partials.file-preview', ['url'=>$site->cover_image_url,'label'=>'Immagine attuale'])
                @endif
                <div class="file-preview-box">
                    <i class="bi bi-cloud-upload fs-3 text-muted d-block mb-1"></i>
                    <input type="file" name="cover_image" class="form-control" accept="image/*"
                           onchange="previewImg(this)">
                    <div class="form-text">JPG, PNG, WebP — consigliato 16:9</div>
                </div>
                <img id="imgPreview" class="mt-2 img-fluid rounded" style="display:none;max-height:120px;object-fit:cover">
            </div>
        </div>

        {{-- 5. AR --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-badge-ar me-1"></i> Realtà Aumentata</div>
            <div class="section-body">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="has_ar_content" value="1"
                           id="hasAR" {{ old('has_ar_content', $site->has_ar_content ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="hasAR">Contenuti AR 3D disponibili</label>
                </div>
                <div class="form-text">Se attivo, l'app mostrerà le fasi storiche e i modelli 3D. Se disattivo mostrerà solo la scheda informativa del sito.</div>
            </div>
        </div>

        {{-- 6. Pubblicazione --}}
        <div class="form-section-card">
            <div class="section-header"><i class="bi bi-send me-1"></i> Pubblicazione</div>
            <div class="section-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Stato</label>
                    <select name="status" class="form-select">
                        @foreach(['draft'=>'Bozza','published'=>'Pubblicato','archived'=>'Archiviato'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('status', $site->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label fw-semibold">Ordinamento</label>
                    <input type="number" name="sort_order" class="form-control"
                           value="{{ old('sort_order', $site->sort_order ?? 0) }}">
                    <div class="form-text">Numero più basso = prima nell'elenco</div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Actions --}}
<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna sito' : 'Crea sito' }}
    </button>
    <a href="{{ route('admin.sites.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

@push('scripts')
<script>
function autoSlug(val) {
    const f = document.getElementById('slugField');
    if (f && !f.dataset.edited)
        f.value = val.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
}
document.getElementById('slugField')?.addEventListener('input', () => {
    document.getElementById('slugField').dataset.edited = '1';
});
function previewImg(input) {
    const el = document.getElementById('imgPreview');
    if (input.files?.[0]) {
        el.src = URL.createObjectURL(input.files[0]);
        el.style.display = 'block';
    }
}
</script>
@endpush

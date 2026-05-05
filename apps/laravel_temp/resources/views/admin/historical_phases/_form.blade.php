@php $isEdit = isset($phase) && $phase->exists; @endphp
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
                    <option value="{{ $id }}" {{ old('site_id', $phase->site_id ?? '') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Titolo *</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $phase->title ?? '') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $phase->slug ?? '') }}">
            </div>
            <div class="col-md-7">
                <label class="form-label fw-semibold">Etichetta periodo</label>
                <input type="text" name="period_label" class="form-control"
                       value="{{ old('period_label', $phase->period_label ?? '') }}"
                       placeholder="XIII sec., Età romana, Rinascimento...">
                <div class="form-text">Etichetta mostrata nella timeline dell'app</div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Anno da</label>
                <input type="number" name="year_from" class="form-control"
                       value="{{ old('year_from', $phase->year_from ?? '') }}" placeholder="-100">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Anno a</label>
                <input type="number" name="year_to" class="form-control"
                       value="{{ old('year_to', $phase->year_to ?? '') }}" placeholder="1400">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Colore accento</label>
                <div class="input-group">
                    <input type="color" class="form-control form-control-color"
                           id="phaseColor" value="{{ old('color', $phase->color ?? '#3498db') }}"
                           oninput="document.getElementById('phaseColorTxt').value=this.value">
                    <input type="text" class="form-control" id="phaseColorTxt" name="color"
                           value="{{ old('color', $phase->color ?? '#3498db') }}"
                           oninput="document.getElementById('phaseColor').value=this.value"
                           pattern="^#[0-9A-Fa-f]{6}$">
                </div>
                <div class="form-text">Colore nella timeline dell'app</div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Ordinamento</label>
                <input type="number" name="sort_order" class="form-control"
                       value="{{ old('sort_order', $phase->sort_order ?? 0) }}">
            </div>
        </div>
    </div>
</div>

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-text-paragraph me-1"></i> Contenuto</div>
    <div class="section-body">
        <div class="mb-3">
            <label class="form-label fw-semibold">Descrizione</label>
            <textarea name="description" class="form-control" rows="5">{{ old('description', $phase->description ?? '') }}</textarea>
        </div>
        <div>
            <label class="form-label fw-semibold">Fonti storiche</label>
            <textarea name="historical_sources" class="form-control" rows="3"
                      placeholder="Riferimenti bibliografici, documenti, archeologia...">{{ old('historical_sources', $phase->historical_sources ?? '') }}</textarea>
        </div>
    </div>
</div>

</div>
<div class="col-lg-4">

<div class="form-section-card">
    <div class="section-header"><i class="bi bi-send me-1"></i> Pubblicazione</div>
    <div class="section-body">
        <label class="form-label fw-semibold">Stato</label>
        <select name="status" class="form-select">
            @foreach(['draft'=>'Bozza','published'=>'Pubblicato','archived'=>'Archiviato'] as $val => $lbl)
            <option value="{{ $val }}" {{ old('status', $phase->status ?? 'draft') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
</div>

</div>
</div>

<div class="d-flex gap-2 mt-2 mb-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Aggiorna fase' : 'Crea fase' }}
    </button>
    <a href="{{ route('admin.historical-phases.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-x me-1"></i> Annulla
    </a>
</div>

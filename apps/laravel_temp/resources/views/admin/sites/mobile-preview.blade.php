@extends('admin.layout')
@section('title', 'Anteprima App — '.$site->name)
@push('head')
<script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
@endpush

@section('content')
@php
    $breadcrumbs = [
        ['label'=>'Siti culturali','url'=>route('admin.sites.index')],
        ['label'=>$site->name,'url'=>route('admin.sites.edit',$site)],
        ['label'=>'Anteprima App'],
    ];
    $phases = $site->historicalPhases;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-phone me-2"></i>Anteprima App — {{ $site->name }}</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Simulatore mobile + viewer 3D</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/api/sites/'.$site->id.'/ar-content') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-code-slash me-1"></i> Apri JSON API
        </a>
        <button class="btn btn-outline-primary btn-sm" onclick="copyEndpoint()">
            <i class="bi bi-clipboard me-1"></i> Copia endpoint
        </button>
        <a href="{{ route('admin.sites.edit', $site) }}" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-pencil me-1"></i> Modifica sito
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- ── COLONNA SINISTRA — Simulatore smartphone ─────────────────────── --}}
    <div class="col-lg-4 d-flex flex-column align-items-center">
        <div class="phone-frame">
            <div class="phone-notch"></div>
            <div class="phone-screen">
                <div class="phone-status-bar">
                    <span>9:41</span>
                    <span><i class="bi bi-wifi"></i> <i class="bi bi-battery-full"></i></span>
                </div>
                <div class="phone-topbar">
                    <i class="bi bi-arrow-left text-white" style="font-size:.8rem"></i>
                    <span class="phone-site-name">{{ $site->name }}</span>
                    <i class="bi bi-info-circle text-white" style="font-size:.8rem"></i>
                </div>
                <div class="phone-content">
                    {{-- Cover --}}
                    @if($site->cover_image_url)
                        <img src="{{ $site->cover_image_url }}" class="phone-cover">
                    @else
                        <div class="phone-cover-placeholder"><i class="bi bi-building"></i></div>
                    @endif

                    <div class="phone-site-name">{{ $site->name }}</div>
                    <div class="phone-city"><i class="bi bi-geo-alt"></i> {{ $site->city }}{{ $site->province ? ', '.$site->province : '' }}</div>
                    <div class="phone-desc">{{ Str::limit($site->short_description, 100) }}</div>

                    {{-- Timeline --}}
                    @if($phases->count())
                    <div style="color:rgba(255,255,255,.4);font-size:.6rem;margin-bottom:.3rem;text-transform:uppercase;letter-spacing:.06em">Fasi storiche</div>
                    <div class="phone-timeline" id="phoneTimeline">
                        @foreach($phases as $i => $phase)
                        <button class="phone-phase-btn {{ $i === 0 ? 'active' : '' }}"
                                onclick="selectPhase({{ $i }})"
                                data-phase="{{ $i }}">
                            {{ $phase->period_label ?? $phase->title }}
                        </button>
                        @endforeach
                    </div>

                    {{-- Phase detail --}}
                    <div id="phonePhaseDetail" style="background:rgba(255,255,255,.08);border-radius:.4rem;padding:.5rem;margin-bottom:.5rem">
                        <div id="phonePhaseName" style="color:#fff;font-size:.8rem;font-weight:600">{{ $phases->first()->title ?? '' }}</div>
                        <div id="phonePhaseDesc" style="color:rgba(255,255,255,.6);font-size:.68rem;margin-top:.2rem">{{ Str::limit($phases->first()->description ?? '', 80) }}</div>
                    </div>
                    @endif

                    {{-- Hotspots list --}}
                    <div id="phoneHotspots"></div>

                    <div class="phone-ar-btn">
                        <i class="bi bi-camera-fill me-1"></i> Avvia AR
                    </div>
                </div>
            </div>
        </div>
        <div class="text-muted mt-3 text-center" style="font-size:.75rem">
            <i class="bi bi-info-circle me-1"></i> Anteprima sola lettura — interattività simulata
        </div>
    </div>

    {{-- ── COLONNA DESTRA — Viewer 3D + dati tecnici ───────────────────── --}}
    <div class="col-lg-8">
        {{-- Viewer 3D --}}
        <div class="admin-card mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-box me-1"></i> <span id="viewerPhaseTitle">{{ $phases->first()->title ?? 'Nessuna fase' }}</span></h6>
                <span class="text-muted" style="font-size:.8rem" id="viewerModelTitle">—</span>
            </div>

            <model-viewer
                id="arModelViewer"
                src=""
                camera-controls
                auto-rotate
                shadow-intensity="1"
                style="width:100%;height:420px;border-radius:.5rem;background:#1a1a2e;">
                <div slot="error" style="color:#fff;padding:2rem;text-align:center">
                    <i class="bi bi-exclamation-triangle" style="font-size:2rem"></i><br>
                    <span style="font-size:.875rem">Modello non disponibile o formato non supportato</span>
                </div>
            </model-viewer>

            <div id="noModelMsg" class="empty-state py-4" style="display:none">
                <i class="bi bi-box"></i>
                <h5>Nessun modello 3D disponibile</h5>
                <p>Questa fase non ha modelli 3D caricati.</p>
            </div>

            <div class="d-flex align-items-center gap-3 mt-3">
                <label class="text-muted" style="font-size:.8rem;white-space:nowrap">
                    <i class="bi bi-eye me-1"></i> Reale ↔ Ricostruzione
                </label>
                <input type="range" id="opacitySlider" class="form-range" min="0" max="100" value="100"
                       oninput="applyOpacity(this.value)">
                <span id="opacityVal" class="text-muted" style="font-size:.8rem;min-width:35px">100%</span>
            </div>
        </div>

        {{-- Anchor card --}}
        <div class="admin-card mb-3" id="anchorCard">
            <h6 class="fw-bold mb-3"><i class="bi bi-crosshair me-1"></i> Ancoraggio AR</h6>
            <div id="anchorData">
                <p class="text-muted mb-0" style="font-size:.875rem">Seleziona una fase con ancoraggi configurati.</p>
            </div>
        </div>

        {{-- Hotspots --}}
        <div class="admin-card mb-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-pin-map-fill me-1"></i> Hotspot fase</h6>
            <div id="hotspotList">
                <p class="text-muted mb-0" style="font-size:.875rem">Nessun hotspot per questa fase.</p>
            </div>
        </div>

        {{-- Debug section --}}
        <div class="admin-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-bug me-1 text-danger"></i> Debug contenuti</h6>
            @php
                $issues = [];
                foreach ($phases as $phase) {
                    if ($phase->models3d->isEmpty())
                        $issues[] = ['warning', "Fase \"{$phase->title}\" senza modelli 3D"];
                    foreach ($phase->models3d as $model) {
                        if (!$model->file_glb)
                            $issues[] = ['danger', "Modello \"{$model->title}\" senza file GLB"];
                        if ($model->arAnchors->isEmpty())
                            $issues[] = ['warning', "Modello \"{$model->title}\" senza ancoraggi"];
                        foreach ($model->arAnchors as $anchor) {
                            if ($anchor->status !== 'published')
                                $issues[] = ['warning', "Ancoraggio \"{$anchor->name}\" non pubblicato"];
                            if (!$anchor->is_active)
                                $issues[] = ['warning', "Ancoraggio \"{$anchor->name}\" non attivo"];
                        }
                    }
                    foreach ($phase->hotspots as $hs) {
                        if (!$hs->is_active ?? false)
                            $issues[] = ['secondary', "Hotspot \"{$hs->title}\" non attivo"];
                    }
                    if ($phase->status !== 'published')
                        $issues[] = ['warning', "Fase \"{$phase->title}\" in stato \"{$phase->status}\" — non sarà visibile nell'app"];
                }
            @endphp
            @if(empty($issues))
                <div class="text-success" style="font-size:.875rem">
                    <i class="bi bi-check-circle-fill me-1"></i> Nessun problema rilevato.
                </div>
            @else
                <div class="d-flex flex-column gap-2">
                @foreach($issues as [$lvl, $msg])
                    <div class="d-flex align-items-start gap-2" style="font-size:.8rem">
                        <span class="badge bg-{{ $lvl }} mt-1" style="flex-shrink:0">
                            {{ $lvl === 'danger' ? 'Errore' : ($lvl === 'warning' ? 'Avviso' : 'Info') }}
                        </span>
                        <span>{{ $msg }}</span>
                    </div>
                @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Data JS ─────────────────────────────────────────────────────────── --}}
@push('scripts')
<script>
const SITE_ID = {{ $site->id }};
const API_BASE = '{{ url('/api') }}';

const phases = @json($phases->map(function($phase) {
    return [
        'id'     => $phase->id,
        'title'  => $phase->title,
        'period' => $phase->period_label ?? $phase->title,
        'desc'   => Str::limit($phase->description ?? '', 120),
        'color'  => $phase->color ?? '#c9a84c',
        'models' => $phase->models3d->map(function($m) {
            return [
                'id'      => $m->id,
                'title'   => $m->title,
                'glb_url' => $m->file_glb_url,
                'anchors' => $m->arAnchors->values(),
            ];
        })->values(),
        'hotspots' => $phase->hotspots->map(function($h) {
            return ['id'=>$h->id,'title'=>$h->title,'description'=>$h->description ?? '','is_active'=>$h->is_active ?? true];
        })->values(),
    ];
})->values());

let currentPhaseIdx = 0;

function selectPhase(idx) {
    currentPhaseIdx = idx;
    const phase = phases[idx];
    if (!phase) return;

    // Update phone timeline
    document.querySelectorAll('.phone-phase-btn').forEach((b, i) => {
        b.classList.toggle('active', i === idx);
    });

    // Update phone detail
    document.getElementById('phonePhaseName').textContent = phase.title;
    document.getElementById('phonePhaseDesc').textContent = phase.desc;

    // Update viewer
    document.getElementById('viewerPhaseTitle').textContent = phase.title;

    const viewer = document.getElementById('arModelViewer');
    const noModel = document.getElementById('noModelMsg');
    const model = phase.models?.[0];

    if (model?.glb_url) {
        viewer.style.display = 'block';
        noModel.style.display = 'none';
        viewer.src = model.glb_url;
        document.getElementById('viewerModelTitle').textContent = model.title;
    } else {
        viewer.style.display = 'none';
        noModel.style.display = 'block';
        document.getElementById('viewerModelTitle').textContent = '—';
    }

    // Anchor
    const anchor = model?.anchors?.[0];
    const anchorDiv = document.getElementById('anchorData');
    if (anchor) {
        anchorDiv.innerHTML = `
        <div class="row g-2" style="font-size:.8rem">
            <div class="col-sm-4"><span class="text-muted">Tipo</span><br><strong>${anchor.anchor_type ?? '—'}</strong></div>
            <div class="col-sm-4"><span class="text-muted">Nome</span><br><strong>${anchor.name ?? '—'}</strong></div>
            <div class="col-sm-4"><span class="text-muted">Provider</span><br><strong>${anchor.provider ?? '—'}</strong></div>
            <div class="col-sm-4"><span class="text-muted">Stato</span><br>${badgeSt(anchor.status)}</div>
            <div class="col-sm-4"><span class="text-muted">Attivo</span><br>${badgeAct(anchor.is_active)}</div>
            <div class="col-sm-4"><span class="text-muted">Ext ID</span><br><code style="font-size:.75rem">${anchor.external_anchor_id ?? '—'}</code></div>
            ${anchor.latitude ? `<div class="col-sm-12"><span class="text-muted">GPS</span> ${anchor.latitude}, ${anchor.longitude}${anchor.altitude ? ', alt '+anchor.altitude : ''}</div>` : ''}
            <div class="col-sm-12"><span class="text-muted">Transform</span>
                Pos (${anchor.position_x??0}, ${anchor.position_y??0}, ${anchor.position_z??0}) &nbsp;
                Rot (${anchor.rotation_x??0}, ${anchor.rotation_y??0}, ${anchor.rotation_z??0}) &nbsp;
                Scale (${anchor.scale_x??1}, ${anchor.scale_y??1}, ${anchor.scale_z??1})
            </div>
        </div>`;
    } else {
        anchorDiv.innerHTML = '<p class="text-muted mb-0" style="font-size:.875rem">Nessun ancoraggio per questa fase.</p>';
    }

    // Hotspots
    const hs = phase.hotspots ?? [];
    const hsDiv = document.getElementById('hotspotList');
    const phoneHs = document.getElementById('phoneHotspots');

    if (hs.length) {
        hsDiv.innerHTML = hs.map(h => `
            <div class="d-flex align-items-center gap-2 py-1 border-bottom">
                <i class="bi bi-pin-map-fill text-danger"></i>
                <div style="flex:1;font-size:.875rem"><strong>${h.title}</strong> <span class="text-muted ms-1">${h.description}</span></div>
                ${badgeAct(h.is_active)}
            </div>`).join('');

        phoneHs.innerHTML = `<div style="margin-top:.5rem">${hs.map(h=>`
            <div style="display:flex;align-items:center;gap:.4rem;margin-bottom:.3rem">
                <div style="width:8px;height:8px;background:#c9a84c;border-radius:50%;flex-shrink:0"></div>
                <span style="color:rgba(255,255,255,.7);font-size:.65rem">${h.title}</span>
            </div>`).join('')}</div>`;
    } else {
        hsDiv.innerHTML = '<p class="text-muted mb-0" style="font-size:.875rem">Nessun hotspot per questa fase.</p>';
        phoneHs.innerHTML = '';
    }
}

function badgeSt(s) {
    const m = {published:'success',draft:'secondary',archived:'warning'};
    return `<span class="badge bg-${m[s]||'secondary'}">${s||'—'}</span>`;
}
function badgeAct(v) {
    return v ? `<span class="badge bg-success">Attivo</span>` : `<span class="badge bg-danger">Inattivo</span>`;
}

function applyOpacity(v) {
    document.getElementById('opacityVal').textContent = v + '%';
    document.getElementById('arModelViewer').style.opacity = v / 100;
}

function copyEndpoint() {
    const url = `${location.origin}/api/sites/${SITE_ID}/ar-content`;
    navigator.clipboard.writeText(url).then(() => {
        const btn = event.target.closest('button');
        btn.innerHTML = '<i class="bi bi-check me-1"></i> Copiato!';
        setTimeout(() => btn.innerHTML = '<i class="bi bi-clipboard me-1"></i> Copia endpoint', 2000);
    });
}

// Init first phase
if (phases.length) selectPhase(0);
</script>
@endpush

@endsection

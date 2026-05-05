@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')

@php $breadcrumbs = [['label'=>'Dashboard']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Dashboard</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Panoramica generale dei contenuti AR</p>
    </div>
    <a href="{{ route('admin.sites.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo sito
    </a>
</div>

{{-- ── Stats ─────────────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'geo-alt-fill','value'=>$stats['sites_total'],'label'=>'Siti totali','color'=>'#1e40af','bg'=>'#dbeafe'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'check-circle-fill','value'=>$stats['sites_published'],'label'=>'Siti pubblicati','color'=>'#065f46','bg'=>'#d1fae5'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'clock-history','value'=>$stats['phases'],'label'=>'Fasi storiche','color'=>'#7c3aed','bg'=>'#ede9fe'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'box','value'=>$stats['models'],'label'=>'Modelli 3D','color'=>'#b45309','bg'=>'#fef3c7'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'crosshair','value'=>$stats['anchors'],'label'=>'Ancoraggi AR','color'=>'#0e7490','bg'=>'#cffafe'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'pin-map-fill','value'=>$stats['hotspots'],'label'=>'Hotspot','color'=>'#be185d','bg'=>'#fce7f3'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'images','value'=>$stats['media'],'label'=>'Media caricati','color'=>'#374151','bg'=>'#f3f4f6'])
    </div>
    <div class="col-sm-6 col-xl-3">
        @include('admin.partials.stat-card', ['icon'=>'pencil-fill','value'=>$stats['drafts'],'label'=>'Contenuti in bozza','color'=>'#92400e','bg'=>'#fef3c7'])
    </div>
</div>

<div class="row g-3">
    {{-- ── Ultimi siti modificati ──────────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill me-1 text-primary"></i> Ultimi siti modificati</h6>
                <a href="{{ route('admin.sites.index') }}" class="text-muted" style="font-size:.8rem">Tutti →</a>
            </div>
            @forelse($recentSites as $site)
            <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                @if($site->cover_image_url)
                    <img src="{{ $site->cover_image_url }}" style="width:36px;height:36px;object-fit:cover;border-radius:.35rem;flex-shrink:0">
                @else
                    <div style="width:36px;height:36px;background:#e2e8f0;border-radius:.35rem;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#94a3b8"><i class="bi bi-building"></i></div>
                @endif
                <div style="flex:1;min-width:0">
                    <div class="fw-semibold text-truncate" style="font-size:.875rem">{{ $site->name }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $site->city }} · {{ $site->updated_at->diffForHumans() }}</div>
                </div>
                @include('admin.partials.status-badge', ['status'=>$site->status])
                <a href="{{ route('admin.sites.edit', $site) }}" class="btn-action edit"><i class="bi bi-pencil"></i></a>
            </div>
            @empty
                @include('admin.partials.empty-state', ['icon'=>'geo-alt','title'=>'Nessun sito'])
            @endforelse
        </div>
    </div>

    {{-- ── Ultimi modelli caricati ─────────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="admin-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-box me-1 text-warning"></i> Ultimi modelli 3D</h6>
                <a href="{{ route('admin.models-3d.index') }}" class="text-muted" style="font-size:.8rem">Tutti →</a>
            </div>
            @forelse($recentModels as $model)
            <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div style="width:36px;height:36px;background:#fef3c7;border-radius:.35rem;flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#b45309"><i class="bi bi-box-fill"></i></div>
                <div style="flex:1;min-width:0">
                    <div class="fw-semibold text-truncate" style="font-size:.875rem">{{ $model->title }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $model->site->name ?? '—' }} · {{ $model->updated_at->diffForHumans() }}</div>
                </div>
                @include('admin.partials.status-badge', ['status'=>$model->status])
            </div>
            @empty
                @include('admin.partials.empty-state', ['icon'=>'box','title'=>'Nessun modello'])
            @endforelse
        </div>
    </div>

    {{-- ── Ancoraggi da verificare ──────────────────────────────────────── --}}
    <div class="col-12">
        <div class="admin-card">
            <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle-fill me-1 text-warning"></i> Ancoraggi da verificare</h6>
            @forelse($pendingAnchors as $anchor)
            <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div style="width:32px;height:32px;background:#fef3c7;border-radius:.35rem;display:flex;align-items:center;justify-content:center;color:#b45309;flex-shrink:0"><i class="bi bi-crosshair"></i></div>
                <div style="flex:1">
                    <span class="fw-semibold" style="font-size:.875rem">{{ $anchor->name }}</span>
                    <span class="text-muted ms-2" style="font-size:.75rem">{{ $anchor->site->name ?? '—' }} · {{ $anchor->anchor_type }}</span>
                </div>
                @include('admin.partials.status-badge', ['status'=>$anchor->status])
                @include('admin.partials.active-badge', ['active'=>$anchor->is_active])
                <a href="{{ route('admin.ar-anchors.edit', $anchor) }}" class="btn-action edit"><i class="bi bi-pencil"></i></a>
            </div>
            @empty
                <div class="text-muted" style="font-size:.875rem"><i class="bi bi-check-circle-fill text-success me-1"></i> Tutti gli ancoraggi sono OK.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

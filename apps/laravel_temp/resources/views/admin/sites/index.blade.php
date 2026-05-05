@extends('admin.layout')
@section('title', 'Siti culturali')
@section('content')

@php $breadcrumbs = [['label'=>'Siti culturali']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Siti culturali</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Gestisci i beni culturali con contenuti AR</p>
    </div>
    <a href="{{ route('admin.sites.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo sito
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px"></th>
                    <th>Nome</th>
                    <th>Città</th>
                    <th>Fasi</th>
                    <th>Modelli</th>
                    <th>Ancoraggi</th>
                    <th>AR 3D</th>
                    <th>Stato</th>
                    <th style="width:160px">Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sites as $site)
            <tr>
                <td class="text-center">
                    @if($site->cover_image_url)
                        <img src="{{ $site->cover_image_url }}" style="width:36px;height:36px;object-fit:cover;border-radius:.35rem;">
                    @else
                        <div style="width:36px;height:36px;background:#e2e8f0;border-radius:.35rem;display:inline-flex;align-items:center;justify-content:center;color:#94a3b8"><i class="bi bi-building"></i></div>
                    @endif
                </td>
                <td>
                    <div class="fw-semibold">{{ $site->name }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $site->slug }}</div>
                </td>
                <td>
                    <div>{{ $site->city }}</div>
                    @if($site->latitude)
                    <div class="text-muted" style="font-size:.72rem">{{ number_format($site->latitude,4) }}, {{ number_format($site->longitude,4) }}</div>
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">{{ $site->historical_phases_count ?? $site->historicalPhases()->count() }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">{{ $site->models_3d_count ?? $site->models3d()->count() }}</span>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">{{ $site->ar_anchors_count ?? $site->arAnchors()->count() }}</span>
                </td>
                <td class="text-center">
                    @if($site->has_ar_content)
                        <span class="badge-admin badge-active-true"><i class="bi bi-box-fill"></i> AR</span>
                    @else
                        <span class="text-muted" style="font-size:.8rem">Info</span>
                    @endif
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$site->status])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'previewRoute' => route('admin.sites.mobile-preview', $site),
                        'editRoute'    => route('admin.sites.edit', $site),
                        'deleteRoute'  => route('admin.sites.destroy', $site),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="9">
                @include('admin.partials.empty-state', [
                    'icon'    => 'geo-alt',
                    'title'   => 'Nessun sito culturale',
                    'message' => 'Crea il primo sito per iniziare a gestire i contenuti AR.',
                    'action'  => ['url'=>route('admin.sites.create'),'label'=>'Crea sito'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $sites->links() }}</div>

@endsection

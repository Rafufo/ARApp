@extends('admin.layout')
@section('title', 'Modelli 3D')
@section('content')
@php $breadcrumbs = [['label'=>'Modelli 3D']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Modelli 3D</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Asset GLB/GLTF per la visualizzazione AR</p>
    </div>
    <a href="{{ route('admin.models-3d.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo modello
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px"></th>
                    <th>Titolo</th>
                    <th>Sito</th>
                    <th>Fase</th>
                    <th>Ver.</th>
                    <th>Mobile</th>
                    <th>Dimensione</th>
                    <th>Stato</th>
                    <th>Attivo</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($models as $model)
            <tr>
                <td class="text-center">
                    @if($model->thumbnail_url)
                        <img src="{{ $model->thumbnail_url }}" style="width:36px;height:36px;object-fit:cover;border-radius:.35rem;">
                    @else
                        <div style="width:36px;height:36px;background:#fef3c7;border-radius:.35rem;display:inline-flex;align-items:center;justify-content:center;color:#b45309">
                            <i class="bi bi-box-fill"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <div class="fw-semibold">{{ $model->title }}</div>
                    <div style="font-size:.72rem;color:#64748b">
                        @if($model->file_glb)<span class="badge-admin badge-active-true" style="font-size:.65rem"><i class="bi bi-file-earmark-code"></i> GLB</span>@endif
                        @if($model->file_usdz)<span class="badge-admin badge-active-true" style="font-size:.65rem"><i class="bi bi-apple"></i> USDZ</span>@endif
                    </div>
                </td>
                <td style="font-size:.875rem">{{ $model->site->name ?? '—' }}</td>
                <td style="font-size:.875rem">{{ $model->historicalPhase->title ?? '—' }}</td>
                <td><code style="font-size:.75rem">{{ $model->version ?? '—' }}</code></td>
                <td class="text-center">
                    @include('admin.partials.active-badge', ['active'=>$model->mobile_optimized])
                </td>
                <td style="font-size:.8rem;white-space:nowrap">
                    {{ $model->file_size ? number_format($model->file_size / 1048576, 2) . ' MB' : '—' }}
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$model->status])</td>
                <td>@include('admin.partials.active-badge', ['active'=>$model->is_active])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'editRoute'   => route('admin.models-3d.edit', $model->id),
                        'deleteRoute' => route('admin.models-3d.destroy', $model->id),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="10">
                @include('admin.partials.empty-state', [
                    'icon'    => 'box',
                    'title'   => 'Nessun modello 3D',
                    'message' => 'Carica il primo modello GLB per abilitare la visualizzazione AR.',
                    'action'  => ['url'=>route('admin.models-3d.create'),'label'=>'Carica modello'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $models->links() }}</div>
@endsection

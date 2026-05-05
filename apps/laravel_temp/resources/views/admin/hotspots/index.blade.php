@extends('admin.layout')
@section('title', 'Hotspot')
@section('content')
@php $breadcrumbs = [['label'=>'Hotspot']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Hotspot</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Punti informativi interattivi nel modello 3D</p>
    </div>
    <a href="{{ route('admin.hotspots.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo hotspot
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Titolo</th>
                    <th>Sito</th>
                    <th>Modello</th>
                    <th>Tipo media</th>
                    <th>Posizione</th>
                    <th>Ordine</th>
                    <th>Stato</th>
                    <th>Attivo</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($hotspots as $hs)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $hs->title }}</div>
                    @if($hs->description)<div class="text-muted" style="font-size:.75rem">{{ Str::limit($hs->description, 50) }}</div>@endif
                </td>
                <td style="font-size:.875rem">{{ $hs->site->name ?? '—' }}</td>
                <td style="font-size:.875rem">{{ $hs->model3d->title ?? '—' }}</td>
                <td>
                    @if($hs->media_type)
                    @php $mediaIcons = ['image'=>'image','audio'=>'music-note','video'=>'camera-video','text'=>'text-left']; @endphp
                    <span style="font-size:.8rem">
                        <i class="bi bi-{{ $mediaIcons[$hs->media_type] ?? 'file' }} me-1"></i>{{ $hs->media_type }}
                    </span>
                    @else
                    <span class="text-muted">—</span>
                    @endif
                </td>
                <td style="font-size:.75rem;color:#64748b">
                    @if($hs->position_x !== null)
                    ({{ number_format($hs->position_x,2) }}, {{ number_format($hs->position_y,2) }}, {{ number_format($hs->position_z,2) }})
                    @else —
                    @endif
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">{{ $hs->sort_order }}</span>
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$hs->status])</td>
                <td>@include('admin.partials.active-badge', ['active'=>$hs->is_active])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'editRoute'   => route('admin.hotspots.edit', $hs->id),
                        'deleteRoute' => route('admin.hotspots.destroy', $hs->id),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="9">
                @include('admin.partials.empty-state', [
                    'icon'    => 'pin-map',
                    'title'   => 'Nessun hotspot',
                    'message' => 'Aggiungi hotspot per arricchire i modelli 3D con informazioni contestuali.',
                    'action'  => ['url'=>route('admin.hotspots.create'),'label'=>'Crea hotspot'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $hotspots->links() }}</div>
@endsection

@extends('admin.layout')
@section('title', 'Ancoraggi AR')
@section('content')
@php $breadcrumbs = [['label'=>'Ancoraggi AR']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Ancoraggi AR</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Punti di ancoraggio per la realtà aumentata</p>
    </div>
    <a href="{{ route('admin.ar-anchors.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo ancoraggio
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Sito</th>
                    <th>Modello</th>
                    <th>Tipo</th>
                    <th>Provider</th>
                    <th>Marker / GPS</th>
                    <th>Stato</th>
                    <th>Attivo</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($anchors as $anchor)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $anchor->name }}</div>
                    @if($anchor->external_anchor_id)
                    <div class="text-muted" style="font-size:.72rem"><code>{{ Str::limit($anchor->external_anchor_id, 20) }}</code></div>
                    @endif
                </td>
                <td style="font-size:.875rem">{{ $anchor->site->name ?? '—' }}</td>
                <td style="font-size:.875rem">{{ $anchor->model3d->title ?? '—' }}</td>
                <td>
                    @php $typeColors = ['image_marker'=>'#dbeafe','geo'=>'#d1fae5','qr_code'=>'#ede9fe','object'=>'#fef3c7']; @endphp
                    <span style="background:{{ $typeColors[$anchor->anchor_type] ?? '#f3f4f6' }};color:#374151;padding:.15rem .5rem;border-radius:999px;font-size:.72rem;font-weight:600">
                        {{ $anchor->anchor_type }}
                    </span>
                </td>
                <td style="font-size:.8rem">{{ $anchor->provider ?? '—' }}</td>
                <td style="font-size:.8rem">
                    @if($anchor->marker_image)
                        <i class="bi bi-image text-primary"></i> {{ number_format($anchor->marker_width ?? 0, 2) }}×{{ number_format($anchor->marker_height ?? 0, 2) }}m
                    @elseif($anchor->latitude)
                        <i class="bi bi-geo-alt text-success"></i> {{ number_format($anchor->latitude, 4) }}, {{ number_format($anchor->longitude, 4) }}
                    @elseif($anchor->qr_value)
                        <i class="bi bi-qr-code text-purple"></i> QR
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$anchor->status])</td>
                <td>@include('admin.partials.active-badge', ['active'=>$anchor->is_active])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'editRoute'   => route('admin.ar-anchors.edit', $anchor->id),
                        'deleteRoute' => route('admin.ar-anchors.destroy', $anchor->id),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="9">
                @include('admin.partials.empty-state', [
                    'icon'    => 'crosshair',
                    'title'   => 'Nessun ancoraggio AR',
                    'message' => 'Configura un ancoraggio per posizionare i modelli 3D nella realtà.',
                    'action'  => ['url'=>route('admin.ar-anchors.create'),'label'=>'Crea ancoraggio'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $anchors->links() }}</div>
@endsection

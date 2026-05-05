@extends('admin.layout')
@section('title', 'Fasi storiche')
@section('content')
@php $breadcrumbs = [['label'=>'Fasi storiche']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Fasi storiche</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Periodi cronologici associati ai siti AR</p>
    </div>
    <a href="{{ route('admin.historical-phases.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuova fase
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Titolo</th>
                    <th>Sito</th>
                    <th>Periodo</th>
                    <th>Anni</th>
                    <th>Colore</th>
                    <th>Stato</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($phases as $phase)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $phase->title }}</div>
                    @if($phase->slug)<div class="text-muted" style="font-size:.75rem">{{ $phase->slug }}</div>@endif
                </td>
                <td>
                    <span style="font-size:.875rem">{{ $phase->site->name ?? '—' }}</span>
                </td>
                <td>{{ $phase->period_label ?? '—' }}</td>
                <td>
                    <span class="text-muted" style="font-size:.8rem">
                        {{ $phase->year_from ?? '?' }} — {{ $phase->year_to ?? '?' }}
                    </span>
                </td>
                <td>
                    @if($phase->color)
                    <span style="display:inline-flex;align-items:center;gap:.4rem;font-size:.8rem">
                        <span style="width:14px;height:14px;border-radius:50%;background:{{ $phase->color }};flex-shrink:0;border:1px solid rgba(0,0,0,.1)"></span>
                        <code style="font-size:.72rem">{{ $phase->color }}</code>
                    </span>
                    @else
                    <span class="text-muted">—</span>
                    @endif
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$phase->status])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'editRoute'   => route('admin.historical-phases.edit', $phase->id),
                        'deleteRoute' => route('admin.historical-phases.destroy', $phase->id),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="7">
                @include('admin.partials.empty-state', [
                    'icon'    => 'clock-history',
                    'title'   => 'Nessuna fase storica',
                    'message' => 'Crea la prima fase per strutturare la cronologia di un sito.',
                    'action'  => ['url'=>route('admin.historical-phases.create'),'label'=>'Crea fase'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $phases->links() }}</div>
@endsection

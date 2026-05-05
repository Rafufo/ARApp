@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Modelli 3D</h2>
    <a href="{{ route('admin.models-3d.create') }}" class="btn btn-primary">+ Nuovo modello</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr><th>Titolo</th><th>Sito</th><th>Fase</th><th>Versione</th><th>Status</th><th>Attivo</th><th>Azioni</th></tr></thead>
    <tbody>
    @forelse($models as $model)
    <tr>
        <td>{{ $model->title }}</td>
        <td>{{ $model->site->name ?? '—' }}</td>
        <td>{{ $model->historicalPhase->title ?? '—' }}</td>
        <td>{{ $model->version }}</td>
        <td><span class="badge bg-{{ $model->status === 'published' ? 'success' : 'secondary' }}">{{ $model->status }}</span></td>
        <td>{{ $model->is_active ? '✓' : '✗' }}</td>
        <td>
            <a href="{{ route('admin.models-3d.edit', $model) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.models-3d.destroy', $model) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="7" class="text-center">Nessun modello.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $models->links() }}
@endsection

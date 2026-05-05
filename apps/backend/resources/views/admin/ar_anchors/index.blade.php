@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Ancoraggi AR</h2>
    <a href="{{ route('admin.ar-anchors.create') }}" class="btn btn-primary">+ Nuovo ancoraggio</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr><th>Nome</th><th>Sito</th><th>Tipo</th><th>Status</th><th>Attivo</th><th>Azioni</th></tr></thead>
    <tbody>
    @forelse($anchors as $anchor)
    <tr>
        <td>{{ $anchor->name }}</td>
        <td>{{ $anchor->site->name ?? '—' }}</td>
        <td><code>{{ $anchor->anchor_type }}</code></td>
        <td><span class="badge bg-{{ $anchor->status === 'published' ? 'success' : 'secondary' }}">{{ $anchor->status }}</span></td>
        <td>{{ $anchor->is_active ? '✓' : '✗' }}</td>
        <td>
            <a href="{{ route('admin.ar-anchors.edit', $anchor) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.ar-anchors.destroy', $anchor) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="6" class="text-center">Nessun ancoraggio.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $anchors->links() }}
@endsection

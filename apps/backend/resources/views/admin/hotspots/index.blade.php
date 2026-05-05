@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Hotspot</h2>
    <a href="{{ route('admin.hotspots.create') }}" class="btn btn-primary">+ Nuovo hotspot</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr><th>Titolo</th><th>Sito</th><th>Media type</th><th>Status</th><th>Attivo</th><th>Azioni</th></tr></thead>
    <tbody>
    @forelse($hotspots as $hs)
    <tr>
        <td>{{ $hs->title }}</td>
        <td>{{ $hs->site->name ?? '—' }}</td>
        <td>{{ $hs->media_type }}</td>
        <td><span class="badge bg-{{ $hs->status === 'published' ? 'success' : 'secondary' }}">{{ $hs->status }}</span></td>
        <td>{{ $hs->is_active ? '✓' : '✗' }}</td>
        <td>
            <a href="{{ route('admin.hotspots.edit', $hs) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.hotspots.destroy', $hs) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="6" class="text-center">Nessun hotspot.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $hotspots->links() }}
@endsection

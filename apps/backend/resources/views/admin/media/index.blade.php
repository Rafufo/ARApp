@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Media</h2>
    <a href="{{ route('admin.media.create') }}" class="btn btn-primary">+ Nuovo media</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr><th>Titolo</th><th>Sito</th><th>Tipo</th><th>Size</th><th>Status</th><th>Azioni</th></tr></thead>
    <tbody>
    @forelse($media as $m)
    <tr>
        <td>{{ $m->title ?? basename($m->file_path) }}</td>
        <td>{{ $m->site->name ?? '—' }}</td>
        <td>{{ $m->type }}</td>
        <td>{{ $m->file_size ? number_format($m->file_size / 1024, 1) . ' KB' : '—' }}</td>
        <td><span class="badge bg-{{ $m->status === 'published' ? 'success' : 'secondary' }}">{{ $m->status }}</span></td>
        <td>
            <a href="{{ route('admin.media.edit', $m) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.media.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="6" class="text-center">Nessun media.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $media->links() }}
@endsection

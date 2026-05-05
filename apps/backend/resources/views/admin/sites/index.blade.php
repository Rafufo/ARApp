@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Siti</h2>
    <a href="{{ route('admin.sites.create') }}" class="btn btn-primary">+ Nuovo sito</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr>
        <th>Nome</th><th>Città</th><th>Status</th><th>Azioni</th>
    </tr></thead>
    <tbody>
    @forelse($sites as $site)
    <tr>
        <td>{{ $site->name }}</td>
        <td>{{ $site->city }}</td>
        <td><span class="badge bg-{{ $site->status === 'published' ? 'success' : ($site->status === 'draft' ? 'secondary' : 'warning') }}">{{ $site->status }}</span></td>
        <td>
            <a href="{{ route('admin.sites.edit', $site) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.sites.destroy', $site) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="4" class="text-center">Nessun sito.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $sites->links() }}
@endsection

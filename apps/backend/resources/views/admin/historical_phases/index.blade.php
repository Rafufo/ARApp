@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Fasi Storiche</h2>
    <a href="{{ route('admin.historical-phases.create') }}" class="btn btn-primary">+ Nuova fase</a>
</div>
<table class="table table-bordered table-hover">
    <thead class="table-dark"><tr><th>Titolo</th><th>Sito</th><th>Periodo</th><th>Status</th><th>Azioni</th></tr></thead>
    <tbody>
    @forelse($phases as $phase)
    <tr>
        <td>{{ $phase->title }}</td>
        <td>{{ $phase->site->name ?? '—' }}</td>
        <td>{{ $phase->period_label }}</td>
        <td><span class="badge bg-{{ $phase->status === 'published' ? 'success' : 'secondary' }}">{{ $phase->status }}</span></td>
        <td>
            <a href="{{ route('admin.historical-phases.edit', $phase) }}" class="btn btn-sm btn-warning">Modifica</a>
            <form method="POST" action="{{ route('admin.historical-phases.destroy', $phase) }}" class="d-inline" onsubmit="return confirm('Eliminare?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Elimina</button>
            </form>
        </td>
    </tr>
    @empty<tr><td colspan="5" class="text-center">Nessuna fase.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $phases->links() }}
@endsection

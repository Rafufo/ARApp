@extends('admin.layout')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>🔍 DetectImage — Sincronizzazione</h2>
    <span class="badge bg-{{ $stats['online'] ? 'success' : 'danger' }} fs-6">
        {{ $stats['online'] ? '● Online' : '● Offline' }}
        @if($stats['online']) — {{ $stats['indexed'] }} immagini indicizzate @endif
    </span>
</div>

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

{{-- Training status --}}
@if(isset($training['status']) && in_array($training['status'], ['running', 'pending']))
<div class="alert alert-info" id="trainingAlert">
    ⏳ Indicizzazione FAISS in corso…
    <span id="trainingCount">{{ $training['indexed_count'] ?? '?' }} immagini</span>
    <button class="btn btn-sm btn-outline-primary ms-3" onclick="pollTraining()">Aggiorna</button>
</div>
@endif

{{-- Global actions --}}
<div class="card mb-4">
    <div class="card-header fw-bold">Azioni globali</div>
    <div class="card-body d-flex gap-3 flex-wrap">
        <form method="POST" action="{{ route('admin.detect-image.sync-all') }}">
            @csrf
            <button class="btn btn-primary" onclick="return confirm('Sincronizza tutti i siti con media di tipo recognition?')">
                ↑ Sync tutti i siti
            </button>
        </form>
        <form method="POST" action="{{ route('admin.detect-image.rebuild-index') }}">
            @csrf
            <button class="btn btn-warning">
                ⟳ Ricostruisci indice FAISS
            </button>
        </form>
        @if(!$stats['online'])
        <div class="alert alert-danger py-2 mb-0">
            DetectImage non raggiungibile. Controlla l'URL in <a href="{{ route('admin.settings.index') }}">Impostazioni</a>.
        </div>
        @endif
    </div>
</div>

{{-- Per-site table --}}
<div class="card">
    <div class="card-header fw-bold">Siti</div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nome</th>
                    <th>Slug</th>
                    <th>AR 3D</th>
                    <th>Media recognition</th>
                    <th>Stato sync</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sites as $site)
            <tr>
                <td>{{ $site->name }}</td>
                <td><code>{{ $site->slug }}</code></td>
                <td>{{ $site->has_ar_content ? '✓' : '—' }}</td>
                <td>
                    @if($site->recognition_media_count > 0)
                        <span class="badge bg-success">{{ $site->recognition_media_count }}</span>
                    @else
                        <span class="badge bg-secondary">Nessuna</span>
                    @endif
                </td>
                <td>
                    @if($site->detect_image_synced_at)
                        <span class="text-success">✓ {{ $site->detect_image_synced_at->diffForHumans() }}</span>
                        <br><small class="text-muted">ID: {{ $site->detect_image_id }}</small>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @if($site->recognition_media_count > 0)
                    <form method="POST" action="{{ route('admin.detect-image.sync-site', $site) }}">
                        @csrf
                        <button class="btn btn-sm btn-primary">↑ Sync</button>
                    </form>
                    @else
                    <small class="text-muted">
                        <a href="{{ route('admin.media.create') }}?site_id={{ $site->id }}">+ Aggiungi media recognition</a>
                    </small>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Nessun sito trovato.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function pollTraining() {
    fetch('{{ route('admin.detect-image.training-status') }}')
        .then(r => r.json())
        .then(data => {
            const el = document.getElementById('trainingAlert');
            if (!el) return;
            if (data.status === 'done' || data.status === 'idle') {
                el.className = 'alert alert-success';
                el.innerHTML = '✓ Indicizzazione completata: ' + (data.indexed_count ?? '') + ' immagini.';
                setTimeout(() => location.reload(), 2000);
            } else if (data.status === 'error') {
                el.className = 'alert alert-danger';
                el.innerHTML = '✗ Errore: ' + (data.message ?? '');
            } else {
                document.getElementById('trainingCount').textContent = (data.indexed_count ?? '?') + ' immagini';
                setTimeout(pollTraining, 2000);
            }
        })
        .catch(() => setTimeout(pollTraining, 3000));
}

// Auto-poll if training is running
@if(isset($training['status']) && in_array($training['status'], ['running', 'pending']))
setTimeout(pollTraining, 2000);
@endif
</script>

@endsection

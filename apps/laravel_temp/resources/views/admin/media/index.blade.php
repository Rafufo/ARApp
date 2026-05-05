@extends('admin.layout')
@section('title', 'Media')
@section('content')
@php $breadcrumbs = [['label'=>'Media']]; @endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Media</h4>
        <p class="text-muted mb-0" style="font-size:.875rem">Immagini, audio, video e file di riconoscimento</p>
    </div>
    <a href="{{ route('admin.media.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nuovo media
    </a>
</div>

<div class="admin-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px"></th>
                    <th>Titolo / File</th>
                    <th>Sito</th>
                    <th>Tipo</th>
                    <th>Mime</th>
                    <th>Dimensione</th>
                    <th>Ordine</th>
                    <th>Stato</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            @forelse($media as $m)
            @php
                $isImage = str_starts_with($m->mime_type ?? '', 'image/');
                $fileUrl = $m->file_path ? Storage::url($m->file_path) : null;
                $typeColors = ['image'=>'#dbeafe','audio'=>'#ede9fe','video'=>'#fce7f3','recognition'=>'#d1fae5','document'=>'#fef3c7'];
            @endphp
            <tr>
                <td class="text-center">
                    @if($isImage && $fileUrl)
                        <img src="{{ $fileUrl }}" style="width:36px;height:36px;object-fit:cover;border-radius:.35rem;">
                    @else
                        @php $iconMap = ['image'=>'image','audio'=>'music-note-beamed','video'=>'camera-video','document'=>'file-earmark-text','recognition'=>'search','archive_photo'=>'archive','historical_map'=>'map','texture'=>'palette','other'=>'file']; @endphp
                        <div style="width:36px;height:36px;background:{{ $typeColors[$m->type] ?? '#f3f4f6' }};border-radius:.35rem;display:inline-flex;align-items:center;justify-content:center;color:#374151">
                            <i class="bi bi-{{ $iconMap[$m->type] ?? 'file' }}"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <div class="fw-semibold">{{ $m->title ?? basename($m->file_path) }}</div>
                    @if($m->description)<div class="text-muted" style="font-size:.75rem">{{ Str::limit($m->description, 40) }}</div>@endif
                </td>
                <td style="font-size:.875rem">{{ $m->site->name ?? '—' }}</td>
                <td>
                    <span style="background:{{ $typeColors[$m->type] ?? '#f3f4f6' }};padding:.15rem .5rem;border-radius:999px;font-size:.72rem;font-weight:600;color:#374151">
                        {{ $m->type }}
                    </span>
                </td>
                <td><code style="font-size:.72rem">{{ $m->mime_type ?? '—' }}</code></td>
                <td style="font-size:.8rem;white-space:nowrap">
                    {{ $m->file_size ? ($m->file_size >= 1048576 ? number_format($m->file_size/1048576,2).' MB' : number_format($m->file_size/1024,1).' KB') : '—' }}
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">{{ $m->sort_order }}</span>
                </td>
                <td>@include('admin.partials.status-badge', ['status'=>$m->status])</td>
                <td>
                    @include('admin.partials.table-actions', [
                        'editRoute'   => route('admin.media.edit', $m->id),
                        'deleteRoute' => route('admin.media.destroy', $m->id),
                    ])
                </td>
            </tr>
            @empty
            <tr><td colspan="9">
                @include('admin.partials.empty-state', [
                    'icon'    => 'images',
                    'title'   => 'Nessun media',
                    'message' => 'Carica immagini, audio o video per arricchire i contenuti AR.',
                    'action'  => ['url'=>route('admin.media.create'),'label'=>'Carica media'],
                ])
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $media->links() }}</div>
@endsection

{{-- Usage: @include('admin.partials.file-preview', ['url'=>$site->cover_image_url,'label'=>'Cover attuale']) --}}
@if(isset($url) && $url)
<div class="file-preview-box mb-2">
    @if(isset($type) && $type === '3d')
        <div class="d-flex align-items-center gap-2 text-muted">
            <i class="bi bi-box fs-2"></i>
            <div>
                <div class="fw-semibold">File caricato</div>
                @if(isset($filename))<small>{{ $filename }}</small>@endif
            </div>
        </div>
    @else
        <img src="{{ $url }}" alt="{{ $label ?? 'Preview' }}" class="img-fluid" style="max-height:140px; border-radius:.4rem;">
    @endif
    <div class="mt-1 text-muted" style="font-size:.75rem;">{{ $label ?? 'File attuale' }}</div>
</div>
@endif

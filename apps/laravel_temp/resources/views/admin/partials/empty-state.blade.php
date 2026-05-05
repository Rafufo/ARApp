{{-- Usage: @include('admin.partials.empty-state', ['icon'=>'inbox','title'=>'Nessun record','message'=>'...','action'=>['url'=>'...','label'=>'Crea']]) --}}
<div class="empty-state">
    <div><i class="bi bi-{{ $icon ?? 'inbox' }}"></i></div>
    <h5>{{ $title ?? 'Nessun elemento trovato' }}</h5>
    <p>{{ $message ?? 'Non ci sono ancora elementi da visualizzare.' }}</p>
    @if(isset($action))
    <a href="{{ $action['url'] }}" class="btn btn-primary btn-sm mt-2">
        <i class="bi bi-plus-lg me-1"></i>{{ $action['label'] }}
    </a>
    @endif
</div>

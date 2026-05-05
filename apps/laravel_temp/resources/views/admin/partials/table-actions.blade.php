{{-- Usage: @include('admin.partials.table-actions', ['editRoute'=>'...','deleteRoute'=>'...','previewRoute'=>null]) --}}
<div class="d-flex gap-1">
    @if(isset($previewRoute))
    <a href="{{ $previewRoute }}" class="btn-action view" title="Anteprima App" target="_blank">
        <i class="bi bi-phone"></i>
    </a>
    @endif
    @if(isset($showRoute))
    <a href="{{ $showRoute }}" class="btn-action view" title="Visualizza">
        <i class="bi bi-eye"></i>
    </a>
    @endif
    @if(isset($editRoute))
    <a href="{{ $editRoute }}" class="btn-action edit" title="Modifica">
        <i class="bi bi-pencil"></i>
    </a>
    @endif
    @if(isset($deleteRoute))
    <form method="POST" action="{{ $deleteRoute }}" class="d-inline"
          onsubmit="return confirm('Eliminare definitivamente?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn-action delete" title="Elimina">
            <i class="bi bi-trash3"></i>
        </button>
    </form>
    @endif
</div>

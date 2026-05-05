{{-- Usage: @include('admin.partials.form-section', ['title'=>'Dati generali','icon'=>'info-circle']) @endcomponent --}}
{{-- Better used as @component or just inline in view --}}
<div class="form-section-card">
    <div class="section-header">
        @if(isset($icon))<i class="bi bi-{{ $icon }} me-1"></i>@endif
        {{ $title ?? 'Sezione' }}
    </div>
    <div class="section-body">
        {{ $slot ?? '' }}
    </div>
</div>

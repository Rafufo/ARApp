@php $active = $active ?? false; @endphp
<span class="badge-admin {{ $active ? 'badge-active-true' : 'badge-active-false' }}">
    <i class="bi bi-{{ $active ? 'toggle-on' : 'toggle-off' }}"></i>
    {{ $active ? 'Attivo' : 'Inattivo' }}
</span>

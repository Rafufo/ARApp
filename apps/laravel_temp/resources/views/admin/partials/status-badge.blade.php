@php $s = $status ?? 'draft'; @endphp
@php $map = ['published' => ['check-circle-fill','badge-status-published'], 'draft' => ['pencil','badge-status-draft'], 'archived' => ['archive-fill','badge-status-archived']]; @endphp
<span class="badge-admin {{ $map[$s][1] ?? 'badge-status-draft' }}">
    <i class="bi bi-{{ $map[$s][0] ?? 'circle' }}"></i>
    {{ ucfirst($s) }}
</span>

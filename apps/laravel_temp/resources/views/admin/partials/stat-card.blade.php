{{-- Usage: @include('admin.partials.stat-card', ['icon'=>'building','value'=>42,'label'=>'Siti','color'=>'#1e3a5f','bg'=>'#dbeafe']) --}}
<div class="stat-card">
    <div class="stat-icon" style="background:{{ $bg ?? '#f3f4f6' }}; color:{{ $color ?? '#374151' }}">
        <i class="bi bi-{{ $icon ?? 'circle' }}"></i>
    </div>
    <div>
        <div class="stat-value">{{ $value ?? 0 }}</div>
        <div class="stat-label">{{ $label ?? '' }}</div>
    </div>
</div>

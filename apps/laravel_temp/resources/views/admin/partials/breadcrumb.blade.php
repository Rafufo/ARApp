@php
    $crumbs = $breadcrumbs ?? [];
@endphp
@if(count($crumbs))
<nav class="admin-breadcrumb">
    <a href="{{ route('admin.sites.index') }}"><i class="bi bi-house"></i></a>
    @foreach($crumbs as $crumb)
        <i class="bi bi-chevron-right"></i>
        @if(!$loop->last && isset($crumb['url']))
            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
        @else
            <span class="current">{{ $crumb['label'] }}</span>
        @endif
    @endforeach
</nav>
@else
<span class="admin-breadcrumb">
    <a href="{{ route('admin.sites.index') }}"><i class="bi bi-house"></i></a>
</span>
@endif

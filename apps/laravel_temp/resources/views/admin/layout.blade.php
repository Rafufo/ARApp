<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — AR Beni Culturali</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@stack('head')
</head>
<body>

{{-- Overlay mobile sidebar --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- ── Sidebar ─────────────────────────────────────────────────────────── --}}
<aside id="adminSidebar">
    <a class="sidebar-brand" href="{{ route('admin.sites.index') }}">
        <i class="bi bi-building-fill brand-icon"></i>
        <span class="brand-text">AR Heritage</span>
    </a>

    <nav class="py-2">
        <div class="nav-section-label">Contenuti</div>

        <a class="nav-item-link {{ request()->routeIs('admin.sites.*') ? 'active' : '' }}"
           href="{{ route('admin.sites.index') }}">
            <i class="bi bi-geo-alt-fill"></i> Siti culturali
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.historical-phases.*') ? 'active' : '' }}"
           href="{{ route('admin.historical-phases.index') }}">
            <i class="bi bi-clock-history"></i> Fasi storiche
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.models-3d.*') ? 'active' : '' }}"
           href="{{ route('admin.models-3d.index') }}">
            <i class="bi bi-box"></i> Modelli 3D
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.ar-anchors.*') ? 'active' : '' }}"
           href="{{ route('admin.ar-anchors.index') }}">
            <i class="bi bi-crosshair"></i> Ancoraggi AR
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.hotspots.*') ? 'active' : '' }}"
           href="{{ route('admin.hotspots.index') }}">
            <i class="bi bi-pin-map-fill"></i> Hotspot
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}"
           href="{{ route('admin.media.index') }}">
            <i class="bi bi-images"></i> Media
        </a>

        <div class="nav-section-label mt-2">App</div>

        <a class="nav-item-link {{ request()->routeIs('admin.detect-image.*') ? 'active' : '' }}"
           href="{{ route('admin.detect-image.index') }}">
            <i class="bi bi-search"></i> DetectImage
        </a>
        <a class="nav-item-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
           href="{{ route('admin.settings.index') }}">
            <i class="bi bi-gear-fill"></i> Impostazioni
        </a>
    </nav>

    <div class="sidebar-footer">
        AR Heritage Admin v1.0
    </div>
</aside>

{{-- ── Topbar ──────────────────────────────────────────────────────────── --}}
<header id="adminTopbar">
    <button class="btn btn-sm btn-link text-muted p-0 d-lg-none me-2" onclick="toggleSidebar()">
        <i class="bi bi-list fs-5"></i>
    </button>

    <div class="topbar-breadcrumb">
        @include('admin.partials.breadcrumb')
    </div>

    <div class="topbar-user ms-auto">
        <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
        <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
        <form method="POST" action="{{ route('logout') }}" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-link text-muted p-0 ms-2" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</header>

{{-- ── Main content ────────────────────────────────────────────────────── --}}
<main id="adminMain">
    <div id="adminContent">
        @foreach (['success','error','warning'] as $type)
            @if(session($type))
            <div class="flash-bar {{ $type }} mb-3">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle-fill' : ($type === 'error' ? 'x-circle-fill' : 'exclamation-triangle-fill') }}"></i>
                {{ session($type) }}
            </div>
            @endif
        @endforeach

        @if($errors->any())
        <div class="flash-bar error mb-3">
            <i class="bi bi-x-circle-fill"></i>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('sidebar-open');
    document.getElementById('sidebarOverlay').classList.toggle('active');
}
function closeSidebar() {
    document.getElementById('adminSidebar').classList.remove('sidebar-open');
    document.getElementById('sidebarOverlay').classList.remove('active');
}
</script>
@stack('scripts')
</body>
</html>

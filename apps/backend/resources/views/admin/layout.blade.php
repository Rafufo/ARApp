<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AR Beni Culturali — Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.sites.index') }}">AR Admin</a>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.sites.index') }}">Siti</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.historical-phases.index') }}">Fasi</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.models-3d.index') }}">Modelli 3D</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.ar-anchors.index') }}">Ancoraggi AR</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.hotspots.index') }}">Hotspot</a>
            <a class="btn btn-sm btn-outline-light" href="{{ route('admin.media.index') }}">Media</a>
        </div>
    </div>
</nav>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

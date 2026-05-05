@extends('admin.layout')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>⚙ Impostazioni App</h2>
    <small class="text-muted">Queste impostazioni vengono lette dall'app Unity all'avvio via <code>GET /api/app-config</code></small>
</div>

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')

    @php
        $groupLabels = [
            'app'       => '📱 App',
            'detection' => '🔍 Riconoscimento',
        ];
    @endphp

    @foreach($grouped as $group => $settings)
    <div class="card mb-4">
        <div class="card-header fw-bold">{{ $groupLabels[$group] ?? ucfirst($group) }}</div>
        <div class="card-body">
            @foreach($settings as $setting)
            <div class="mb-3">
                <label class="form-label fw-semibold">{{ $setting['label'] }}</label>

                @if($setting['type'] === 'boolean')
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                               name="settings[{{ $setting['key'] }}]" value="1"
                               id="setting_{{ $setting['key'] }}"
                               {{ $setting['value'] ? 'checked' : '' }}>
                    </div>

                @elseif($setting['type'] === 'color')
                    <div class="input-group" style="max-width:220px">
                        <input type="color" class="form-control form-control-color"
                               id="color_{{ $setting['key'] }}"
                               value="{{ $setting['value'] }}"
                               oninput="document.getElementById('text_{{ $setting['key'] }}').value=this.value">
                        <input type="text" class="form-control"
                               id="text_{{ $setting['key'] }}"
                               name="settings[{{ $setting['key'] }}]"
                               value="{{ $setting['value'] }}"
                               oninput="document.getElementById('color_{{ $setting['key'] }}').value=this.value"
                               pattern="^#[0-9A-Fa-f]{6}$">
                    </div>

                @elseif($setting['type'] === 'float' || $setting['type'] === 'integer')
                    <input type="number"
                           step="{{ $setting['type'] === 'float' ? '0.01' : '1' }}"
                           class="form-control" style="max-width:160px"
                           name="settings[{{ $setting['key'] }}]"
                           value="{{ $setting['value'] }}">

                @else
                    <input type="{{ $setting['type'] === 'url' ? 'url' : 'text' }}"
                           class="form-control"
                           name="settings[{{ $setting['key'] }}]"
                           value="{{ $setting['value'] }}">
                @endif

                @if(!empty($setting['description']))
                    <div class="form-text">{{ $setting['description'] }}</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    <button type="submit" class="btn btn-primary btn-lg">Salva impostazioni</button>
</form>

<hr class="my-5">
<h5 class="text-muted">Anteprima JSON app-config</h5>
<a href="{{ url('/api/app-config') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
    Apri <code>/api/app-config</code> →
</a>

@endsection

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArAnchor extends Model
{
    protected $fillable = [
        'site_id', 'historical_phase_id', 'model_3d_id', 'name', 'anchor_type',
        'provider', 'external_anchor_id',
        'latitude', 'longitude', 'altitude', 'heading', 'pitch', 'roll',
        'position_x', 'position_y', 'position_z',
        'rotation_x', 'rotation_y', 'rotation_z',
        'scale_x', 'scale_y', 'scale_z',
        'marker_image', 'marker_width', 'marker_height',
        'reference_object_file', 'qr_value',
        'accuracy', 'confidence', 'calibration_data', 'notes',
        'status', 'is_active',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'calibration_data' => 'array',
        'latitude'         => 'float',
        'longitude'        => 'float',
        'altitude'         => 'float',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function historicalPhase()
    {
        return $this->belongsTo(HistoricalPhase::class);
    }

    public function model3d()
    {
        return $this->belongsTo(Model3D::class, 'model_3d_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getMarkerImageUrlAttribute(): ?string
    {
        return $this->marker_image ? Storage::url($this->marker_image) : null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotspot extends Model
{
    protected $fillable = [
        'site_id', 'historical_phase_id', 'model_3d_id',
        'title', 'description',
        'position_x', 'position_y', 'position_z',
        'icon', 'media_type', 'media_url',
        'sort_order', 'status', 'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'position_x' => 'float',
        'position_y' => 'float',
        'position_z' => 'float',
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
}

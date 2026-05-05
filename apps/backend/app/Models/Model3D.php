<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Model3D extends Model
{
    protected $table = 'models_3d';

    protected $fillable = [
        'site_id', 'historical_phase_id', 'title', 'slug', 'description',
        'file_glb', 'file_gltf', 'file_usdz', 'file_fbx_original', 'source_file',
        'thumbnail', 'file_size', 'mime_type', 'version', 'polygons_count',
        'texture_size', 'mobile_optimized', 'draco_compressed',
        'scale_x', 'scale_y', 'scale_z', 'default_opacity',
        'status', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'mobile_optimized'  => 'boolean',
        'draco_compressed'  => 'boolean',
        'is_active'         => 'boolean',
        'default_opacity'   => 'float',
        'scale_x'           => 'float',
        'scale_y'           => 'float',
        'scale_z'           => 'float',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function historicalPhase()
    {
        return $this->belongsTo(HistoricalPhase::class);
    }

    public function arAnchors()
    {
        return $this->hasMany(ArAnchor::class, 'model_3d_id');
    }

    public function hotspots()
    {
        return $this->hasMany(Hotspot::class, 'model_3d_id')->orderBy('sort_order');
    }

    public function media()
    {
        return $this->hasMany(Media::class, 'model_3d_id')->orderBy('sort_order');
    }

    public function modelVersions()
    {
        return $this->hasMany(ModelVersion::class, 'model_3d_id')->orderByDesc('created_at');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFileGlbUrlAttribute(): ?string
    {
        return $this->file_glb ? Storage::url($this->file_glb) : null;
    }

    public function getFileUsdzUrlAttribute(): ?string
    {
        return $this->file_usdz ? Storage::url($this->file_usdz) : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? Storage::url($this->thumbnail) : null;
    }
}

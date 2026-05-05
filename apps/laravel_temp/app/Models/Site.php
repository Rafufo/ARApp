<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Site extends Model
{
    protected $fillable = [
        'uuid', 'name', 'slug', 'short_description', 'description',
        'historical_notes', 'address', 'city', 'province', 'region',
        'country', 'latitude', 'longitude', 'altitude', 'cover_image',
        'status', 'sort_order', 'has_ar_content', 'detect_image_id',
        'detect_image_synced_at', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'latitude'                => 'float',
        'longitude'               => 'float',
        'altitude'                => 'float',
        'has_ar_content'          => 'boolean',
        'detect_image_synced_at'  => 'datetime',
    ];

    public function historicalPhases()
    {
        return $this->hasMany(HistoricalPhase::class)->orderBy('sort_order');
    }

    public function models3d()
    {
        return $this->hasMany(Model3D::class)->orderBy('sort_order');
    }

    public function arAnchors()
    {
        return $this->hasMany(ArAnchor::class);
    }

    public function hotspots()
    {
        return $this->hasMany(Hotspot::class)->orderBy('sort_order');
    }

    public function media()
    {
        return $this->hasMany(Media::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return $this->cover_image ? Storage::url($this->cover_image) : null;
    }
}

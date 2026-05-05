<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoricalPhase extends Model
{
    protected $fillable = [
        'site_id', 'title', 'slug', 'period_label', 'year_from', 'year_to',
        'description', 'historical_sources', 'color', 'sort_order', 'status',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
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
}

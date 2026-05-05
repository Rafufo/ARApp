<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'site_id', 'historical_phase_id', 'model_3d_id', 'hotspot_id',
        'type', 'title', 'description', 'file_path', 'mime_type',
        'file_size', 'sort_order', 'status',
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

    public function hotspot()
    {
        return $this->belongsTo(Hotspot::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }
}

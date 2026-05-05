<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ModelVersion extends Model
{
    protected $fillable = [
        'model_3d_id', 'version', 'file_glb', 'file_usdz',
        'file_size', 'changelog', 'is_current', 'created_by',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];

    public function model3d()
    {
        return $this->belongsTo(Model3D::class, 'model_3d_id');
    }

    public function getFileGlbUrlAttribute(): ?string
    {
        return $this->file_glb ? Storage::url($this->file_glb) : null;
    }

    public function getFileUsdzUrlAttribute(): ?string
    {
        return $this->file_usdz ? Storage::url($this->file_usdz) : null;
    }
}

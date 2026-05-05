<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Model3DResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'slug'            => $this->slug,
            'description'     => $this->description,
            'file_glb_url'    => $this->file_glb_url,
            'file_usdz_url'   => $this->file_usdz_url,
            'thumbnail_url'   => $this->thumbnail_url,
            'version'         => $this->version,
            'default_opacity' => (float) $this->default_opacity,
            'scale'           => [
                'x' => (float) $this->scale_x,
                'y' => (float) $this->scale_y,
                'z' => (float) $this->scale_z,
            ],
            'mobile_optimized' => $this->mobile_optimized,
            'draco_compressed' => $this->draco_compressed,
            'sort_order'       => $this->sort_order,
        ];
    }
}

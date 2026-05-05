<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HotspotResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'position'    => [
                'x' => (float) $this->position_x,
                'y' => (float) $this->position_y,
                'z' => (float) $this->position_z,
            ],
            'icon'       => $this->icon,
            'media_type' => $this->media_type,
            'media_url'  => $this->media_url,
            'sort_order' => $this->sort_order,
        ];
    }
}

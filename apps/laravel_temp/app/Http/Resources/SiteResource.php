<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SiteResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'short_description' => $this->short_description,
            'cover_image_url'   => $this->cover_image_url,
            'city'              => $this->city,
            'province'          => $this->province,
            'region'            => $this->region,
            'country'           => $this->country,
            'latitude'          => $this->latitude,
            'longitude'         => $this->longitude,
            'altitude'          => $this->altitude,
            'has_ar_content'    => (bool) $this->has_ar_content,
        ];
    }
}

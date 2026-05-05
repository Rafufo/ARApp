<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SiteDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'short_description' => $this->short_description,
            'description'       => $this->description,
            'historical_notes'  => $this->historical_notes,
            'address'           => $this->address,
            'city'              => $this->city,
            'province'          => $this->province,
            'region'            => $this->region,
            'country'           => $this->country,
            'latitude'          => $this->latitude,
            'longitude'         => $this->longitude,
            'altitude'          => $this->altitude,
            'cover_image_url'   => $this->cover_image_url,
            'phases'            => HistoricalPhaseResource::collection(
                $this->historicalPhases->where('status', 'published')
            ),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HistoricalPhaseResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'period_label' => $this->period_label,
            'year_from'    => $this->year_from,
            'year_to'      => $this->year_to,
            'description'  => $this->description,
            'color'        => $this->color,
            'sort_order'   => $this->sort_order,
        ];
    }
}

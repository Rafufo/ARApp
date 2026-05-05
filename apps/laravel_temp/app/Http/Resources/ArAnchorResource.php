<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArAnchorResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'anchor_type'      => $this->anchor_type,
            'provider'         => $this->provider,
            'external_anchor_id' => $this->external_anchor_id,
            'marker_image_url' => $this->marker_image_url,
            'marker_width'     => $this->marker_width ? (float) $this->marker_width : null,
            'marker_height'    => $this->marker_height ? (float) $this->marker_height : null,
            'qr_value'         => $this->qr_value,
            'latitude'         => $this->latitude,
            'longitude'        => $this->longitude,
            'altitude'         => $this->altitude,
            'heading'          => $this->heading ? (float) $this->heading : null,
            'pitch'            => $this->pitch ? (float) $this->pitch : null,
            'roll'             => $this->roll ? (float) $this->roll : null,
            'position'         => [
                'x' => (float) $this->position_x,
                'y' => (float) $this->position_y,
                'z' => (float) $this->position_z,
            ],
            'rotation'         => [
                'x' => (float) $this->rotation_x,
                'y' => (float) $this->rotation_y,
                'z' => (float) $this->rotation_z,
            ],
            'scale'            => [
                'x' => (float) $this->scale_x,
                'y' => (float) $this->scale_y,
                'z' => (float) $this->scale_z,
            ],
            'accuracy'         => $this->accuracy ? (float) $this->accuracy : null,
            'confidence'       => $this->confidence ? (float) $this->confidence : null,
            'calibration_data' => $this->calibration_data,
        ];
    }
}

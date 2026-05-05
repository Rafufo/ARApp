<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArContentResource extends JsonResource
{
    public function toArray($request): array
    {
        $site = $this->resource;

        $phases = $site->historicalPhases()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get()
            ->map(function ($phase) {
                $models = $phase->models3d()
                    ->where('status', 'published')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->map(function ($model) {
                        $anchors = $model->arAnchors()
                            ->where('status', 'published')
                            ->where('is_active', true)
                            ->get();

                        $hotspots = $model->hotspots()
                            ->where('status', 'published')
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->get();

                        return array_merge(
                            (new Model3DResource($model))->toArray(request()),
                            [
                                'anchors'  => ArAnchorResource::collection($anchors),
                                'hotspots' => HotspotResource::collection($hotspots),
                            ]
                        );
                    });

                return array_merge(
                    (new HistoricalPhaseResource($phase))->toArray(request()),
                    ['models' => $models]
                );
            });

        return [
            'site'   => [
                'id'        => $site->id,
                'name'      => $site->name,
                'slug'      => $site->slug,
                'latitude'  => $site->latitude,
                'longitude' => $site->longitude,
                'altitude'  => $site->altitude,
            ],
            'phases' => $phases,
        ];
    }
}

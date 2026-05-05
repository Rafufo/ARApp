<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SiteDetailResource;
use App\Http\Resources\SiteResource;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteApiController extends Controller
{
    public function index()
    {
        $sites = Site::published()->orderBy('sort_order')->get();

        return SiteResource::collection($sites);
    }

    public function nearby(Request $request)
    {
        $request->validate([
            'lat'    => 'required|numeric',
            'lng'    => 'required|numeric',
            'radius' => 'nullable|numeric|min:1',
        ]);

        $lat    = (float) $request->lat;
        $lng    = (float) $request->lng;
        $radius = (float) ($request->radius ?? 5000);

        $sites = Site::published()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw("*, (6371000 * ACOS(
                COS(RADIANS(?)) * COS(RADIANS(latitude)) *
                COS(RADIANS(longitude) - RADIANS(?)) +
                SIN(RADIANS(?)) * SIN(RADIANS(latitude))
            )) AS distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radius)
            ->orderBy('distance')
            ->get();

        return SiteResource::collection($sites);
    }

    public function bySlug(string $slug)
    {
        $site = Site::published()->where('slug', $slug)->firstOrFail();
        return new SiteResource($site);
    }

    public function show(int $id)
    {
        $site = Site::published()
            ->with(['historicalPhases' => fn($q) => $q->where('status', 'published')->orderBy('sort_order')])
            ->findOrFail($id);

        return new SiteDetailResource($site);
    }
}

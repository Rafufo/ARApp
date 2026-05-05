<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CalibrateArAnchorRequest;
use App\Http\Resources\ArAnchorResource;
use App\Models\ArAnchor;

class ArAnchorApiController extends Controller
{
    public function byCode(string $code)
    {
        $anchor = ArAnchor::where('qr_value', $code)
            ->where('status', 'published')
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json([
            'site_id'      => $anchor->site_id,
            'anchor_id'    => $anchor->id,
            'redirect_api' => "/api/sites/{$anchor->site_id}/ar-content",
        ]);
    }

    public function calibrate(CalibrateArAnchorRequest $request, int $id)
    {
        $anchor = ArAnchor::findOrFail($id);
        $anchor->update($request->validated());

        return new ArAnchorResource($anchor->fresh());
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArContentResource;
use App\Models\Site;

class ArContentApiController extends Controller
{
    public function show(int $id)
    {
        $site = Site::published()->findOrFail($id);

        return new ArContentResource($site);
    }
}

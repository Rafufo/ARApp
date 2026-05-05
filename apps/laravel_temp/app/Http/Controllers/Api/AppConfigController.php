<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;

class AppConfigController extends Controller
{
    /** Public endpoint — no auth required. Unity reads this at startup. */
    public function show()
    {
        $settings = AppSetting::allAsArray();

        return response()->json([
            'app_name'                 => $settings['app_name']                ?? 'BCServices AR',
            'primary_color'            => $settings['primary_color']           ?? '#3380E6',
            'secondary_color'          => $settings['secondary_color']         ?? '#1A1A2E',
            'laravel_base_url'         => $settings['laravel_base_url']        ?? '',
            'detect_image_url'         => $settings['detect_image_url']        ?? 'http://127.0.0.1:8001',
            'recognition_threshold'    => (float) ($settings['recognition_threshold']    ?? 0.75),
            'recognition_gray_zone'    => (float) ($settings['recognition_gray_zone']    ?? 0.10),
            'recognition_top_k'        => (int)   ($settings['recognition_top_k']        ?? 5),
            'recognition_max_image_size' => (int) ($settings['recognition_max_image_size'] ?? 640),
        ]);
    }
}

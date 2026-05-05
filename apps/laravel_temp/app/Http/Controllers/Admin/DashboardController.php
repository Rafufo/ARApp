<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArAnchor;
use App\Models\HistoricalPhase;
use App\Models\Hotspot;
use App\Models\Media;
use App\Models\Model3D;
use App\Models\Site;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sites_total'     => Site::count(),
            'sites_published' => Site::where('status', 'published')->count(),
            'phases'          => HistoricalPhase::count(),
            'models'          => Model3D::count(),
            'anchors'         => ArAnchor::count(),
            'hotspots'        => Hotspot::count(),
            'media'           => Media::count(),
            'drafts'          => Site::where('status', 'draft')->count()
                                + HistoricalPhase::where('status', 'draft')->count()
                                + Model3D::where('status', 'draft')->count(),
        ];

        $recentSites   = Site::orderByDesc('updated_at')->limit(5)->get();
        $recentModels  = Model3D::with('site')->orderByDesc('updated_at')->limit(5)->get();
        $pendingAnchors = ArAnchor::with('site')
            ->where('status', '!=', 'published')
            ->orWhere('is_active', false)
            ->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentSites', 'recentModels', 'pendingAnchors'));
    }
}

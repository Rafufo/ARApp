<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotspotRequest;
use App\Http\Requests\UpdateHotspotRequest;
use App\Models\HistoricalPhase;
use App\Models\Hotspot;
use App\Models\Model3D;
use App\Models\Site;

class HotspotController extends Controller
{
    public function index()
    {
        $hotspots = Hotspot::with('site')->orderBy('site_id')->orderBy('sort_order')->paginate(20);
        return view('admin.hotspots.index', compact('hotspots'));
    }

    public function create()
    {
        $sites  = Site::orderBy('name')->pluck('name', 'id');
        $phases = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models = Model3D::orderBy('title')->pluck('title', 'id');
        return view('admin.hotspots.create', compact('sites', 'phases', 'models'));
    }

    public function store(StoreHotspotRequest $request)
    {
        Hotspot::create($request->validated());

        return redirect()->route('admin.hotspots.index')->with('success', 'Hotspot creato.');
    }

    public function show(Hotspot $hotspot)
    {
        return view('admin.hotspots.show', compact('hotspot'));
    }

    public function edit(Hotspot $hotspot)
    {
        $sites  = Site::orderBy('name')->pluck('name', 'id');
        $phases = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models = Model3D::orderBy('title')->pluck('title', 'id');
        return view('admin.hotspots.edit', compact('hotspot', 'sites', 'phases', 'models'));
    }

    public function update(UpdateHotspotRequest $request, Hotspot $hotspot)
    {
        $hotspot->update($request->validated());

        return redirect()->route('admin.hotspots.index')->with('success', 'Hotspot aggiornato.');
    }

    public function destroy(Hotspot $hotspot)
    {
        $hotspot->delete();

        return redirect()->route('admin.hotspots.index')->with('success', 'Hotspot eliminato.');
    }
}

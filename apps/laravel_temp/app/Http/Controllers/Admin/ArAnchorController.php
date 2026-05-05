<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArAnchorRequest;
use App\Http\Requests\UpdateArAnchorRequest;
use App\Models\ArAnchor;
use App\Models\HistoricalPhase;
use App\Models\Model3D;
use App\Models\Site;
use App\Traits\FileHelperTrait;

class ArAnchorController extends Controller
{
    use FileHelperTrait;

    public function index()
    {
        $anchors = ArAnchor::with('site')->orderBy('site_id')->paginate(20);
        return view('admin.ar_anchors.index', compact('anchors'));
    }

    public function create()
    {
        $sites   = Site::orderBy('name')->pluck('name', 'id');
        $phases  = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models  = Model3D::orderBy('title')->pluck('title', 'id');
        return view('admin.ar_anchors.create', compact('sites', 'phases', 'models'));
    }

    public function store(StoreArAnchorRequest $request)
    {
        $data   = $request->validated();
        $siteId = $data['site_id'];

        if ($request->hasFile('marker_image')) {
            $data['marker_image'] = $this->uploadFile(
                $request->file('marker_image'),
                "sites/{$siteId}/markers"
            );
        }
        if ($request->hasFile('reference_object_file')) {
            $data['reference_object_file'] = $this->uploadFile(
                $request->file('reference_object_file'),
                "sites/{$siteId}/markers"
            );
        }

        ArAnchor::create($data);

        return redirect()->route('admin.ar-anchors.index')->with('success', 'Ancoraggio AR creato.');
    }

    public function show(ArAnchor $arAnchor)
    {
        return view('admin.ar_anchors.show', compact('arAnchor'));
    }

    public function edit(ArAnchor $arAnchor)
    {
        $sites  = Site::orderBy('name')->pluck('name', 'id');
        $phases = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models = Model3D::orderBy('title')->pluck('title', 'id');
        return view('admin.ar_anchors.edit', compact('arAnchor', 'sites', 'phases', 'models'));
    }

    public function update(UpdateArAnchorRequest $request, ArAnchor $arAnchor)
    {
        $data   = $request->validated();
        $siteId = $arAnchor->site_id;

        if ($request->hasFile('marker_image')) {
            $this->deleteFileIfExists($arAnchor->marker_image);
            $data['marker_image'] = $this->uploadFile(
                $request->file('marker_image'),
                "sites/{$siteId}/markers"
            );
        }
        if ($request->hasFile('reference_object_file')) {
            $this->deleteFileIfExists($arAnchor->reference_object_file);
            $data['reference_object_file'] = $this->uploadFile(
                $request->file('reference_object_file'),
                "sites/{$siteId}/markers"
            );
        }

        $arAnchor->update($data);

        return redirect()->route('admin.ar-anchors.index')->with('success', 'Ancoraggio AR aggiornato.');
    }

    public function destroy(ArAnchor $arAnchor)
    {
        $this->deleteFileIfExists($arAnchor->marker_image);
        $this->deleteFileIfExists($arAnchor->reference_object_file);
        $arAnchor->delete();

        return redirect()->route('admin.ar-anchors.index')->with('success', 'Ancoraggio AR eliminato.');
    }
}

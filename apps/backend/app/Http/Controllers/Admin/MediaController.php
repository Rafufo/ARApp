<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Models\HistoricalPhase;
use App\Models\Hotspot;
use App\Models\Media;
use App\Models\Model3D;
use App\Models\Site;
use App\Traits\FileHelperTrait;

class MediaController extends Controller
{
    use FileHelperTrait;

    public function index()
    {
        $media = Media::with('site')->orderBy('site_id')->orderBy('sort_order')->paginate(20);
        return view('admin.media.index', compact('media'));
    }

    public function create()
    {
        $sites    = Site::orderBy('name')->pluck('name', 'id');
        $phases   = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models   = Model3D::orderBy('title')->pluck('title', 'id');
        $hotspots = Hotspot::orderBy('title')->pluck('title', 'id');
        return view('admin.media.create', compact('sites', 'phases', 'models', 'hotspots'));
    }

    public function store(StoreMediaRequest $request)
    {
        $data   = $request->validated();
        $siteId = $data['site_id'] ?? 'general';

        $data['file_path'] = $this->uploadFile(
            $request->file('file'),
            "sites/{$siteId}/media"
        );
        $data['mime_type'] = $request->file('file')->getMimeType();
        $data['file_size'] = $request->file('file')->getSize();
        unset($data['file']);

        Media::create($data);

        return redirect()->route('admin.media.index')->with('success', 'Media caricato.');
    }

    public function show(Media $medium)
    {
        return view('admin.media.show', compact('medium'));
    }

    public function edit(Media $medium)
    {
        $sites    = Site::orderBy('name')->pluck('name', 'id');
        $phases   = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        $models   = Model3D::orderBy('title')->pluck('title', 'id');
        $hotspots = Hotspot::orderBy('title')->pluck('title', 'id');
        return view('admin.media.edit', compact('medium', 'sites', 'phases', 'models', 'hotspots'));
    }

    public function update(UpdateMediaRequest $request, Media $medium)
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            $this->deleteFileIfExists($medium->file_path);
            $siteId = $medium->site_id ?? 'general';
            $data['file_path'] = $this->uploadFile(
                $request->file('file'),
                "sites/{$siteId}/media"
            );
            $data['mime_type'] = $request->file('file')->getMimeType();
            $data['file_size'] = $request->file('file')->getSize();
            unset($data['file']);
        }

        $medium->update($data);

        return redirect()->route('admin.media.index')->with('success', 'Media aggiornato.');
    }

    public function destroy(Media $medium)
    {
        $this->deleteFileIfExists($medium->file_path);
        $medium->delete();

        return redirect()->route('admin.media.index')->with('success', 'Media eliminato.');
    }
}

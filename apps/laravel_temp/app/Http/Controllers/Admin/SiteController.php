<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;
use App\Models\Site;
use App\Traits\FileHelperTrait;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    use FileHelperTrait;

    public function index()
    {
        $sites = Site::orderBy('sort_order')->orderBy('name')->paginate(20);
        return view('admin.sites.index', compact('sites'));
    }

    public function create()
    {
        return view('admin.sites.create');
    }

    public function store(StoreSiteRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->uploadFile(
                $request->file('cover_image'),
                'sites/cover'
            );
        }

        Site::create($data);

        return redirect()->route('admin.sites.index')->with('success', 'Sito creato.');
    }

    public function show(Site $site)
    {
        return view('admin.sites.show', compact('site'));
    }

    public function edit(Site $site)
    {
        return view('admin.sites.edit', compact('site'));
    }

    public function update(UpdateSiteRequest $request, Site $site)
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $this->deleteFileIfExists($site->cover_image);
            $data['cover_image'] = $this->uploadFile(
                $request->file('cover_image'),
                "sites/{$site->id}/cover"
            );
        }

        $site->update($data);

        return redirect()->route('admin.sites.index')->with('success', 'Sito aggiornato.');
    }

    public function destroy(Site $site)
    {
        $this->deleteFileIfExists($site->cover_image);
        $site->delete();

        return redirect()->route('admin.sites.index')->with('success', 'Sito eliminato.');
    }

    public function mobilePreview(Site $site)
    {
        $site->load([
            'historicalPhases',
            'historicalPhases.models3d',
            'historicalPhases.models3d.arAnchors',
            'historicalPhases.models3d.hotspots',
            'historicalPhases.hotspots',
            'media',
        ]);
        return view('admin.sites.mobile-preview', compact('site'));
    }
}

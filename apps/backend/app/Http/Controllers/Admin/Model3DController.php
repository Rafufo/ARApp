<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreModel3DRequest;
use App\Http\Requests\UpdateModel3DRequest;
use App\Models\HistoricalPhase;
use App\Models\Model3D;
use App\Models\Site;
use App\Traits\FileHelperTrait;
use Illuminate\Support\Str;

class Model3DController extends Controller
{
    use FileHelperTrait;

    private array $modelFileFields = ['file_glb', 'file_gltf', 'file_usdz', 'file_fbx_original', 'source_file'];

    public function index()
    {
        $models = Model3D::with(['site', 'historicalPhase'])->orderBy('site_id')->orderBy('sort_order')->paginate(20);
        return view('admin.models_3d.index', compact('models'));
    }

    public function create()
    {
        $sites  = Site::orderBy('name')->pluck('name', 'id');
        $phases = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        return view('admin.models_3d.create', compact('sites', 'phases'));
    }

    public function store(StoreModel3DRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        $siteId  = $data['site_id'];
        $modelId = 'new';

        foreach ($this->modelFileFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $this->uploadFile(
                    $request->file($field),
                    "sites/{$siteId}/models/{$modelId}"
                );
            }
        }
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), "sites/{$siteId}/models/{$modelId}");
        }

        $model = Model3D::create($data);

        // Re-store files under real model ID
        foreach ($this->modelFileFields as $field) {
            if ($request->hasFile($field)) {
                $this->deleteFileIfExists($model->$field);
                $data[$field] = $this->uploadFile(
                    $request->file($field),
                    "sites/{$siteId}/models/{$model->id}"
                );
            }
        }
        if ($request->hasFile('thumbnail')) {
            $this->deleteFileIfExists($model->thumbnail);
            $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), "sites/{$siteId}/models/{$model->id}");
        }

        $model->update(array_filter($data, fn($k) => in_array($k, array_merge($this->modelFileFields, ['thumbnail'])), ARRAY_FILTER_USE_KEY));

        return redirect()->route('admin.models-3d.index')->with('success', 'Modello 3D creato.');
    }

    public function show(Model3D $models3d)
    {
        return view('admin.models_3d.show', ['model' => $models3d]);
    }

    public function edit(Model3D $models3d)
    {
        $sites  = Site::orderBy('name')->pluck('name', 'id');
        $phases = HistoricalPhase::orderBy('title')->pluck('title', 'id');
        return view('admin.models_3d.edit', ['model' => $models3d, 'sites' => $sites, 'phases' => $phases]);
    }

    public function update(UpdateModel3DRequest $request, Model3D $models3d)
    {
        $data   = $request->validated();
        $siteId = $models3d->site_id;

        foreach ($this->modelFileFields as $field) {
            if ($request->hasFile($field)) {
                $this->deleteFileIfExists($models3d->$field);
                $data[$field] = $this->uploadFile(
                    $request->file($field),
                    "sites/{$siteId}/models/{$models3d->id}"
                );
            }
        }
        if ($request->hasFile('thumbnail')) {
            $this->deleteFileIfExists($models3d->thumbnail);
            $data['thumbnail'] = $this->uploadFile($request->file('thumbnail'), "sites/{$siteId}/models/{$models3d->id}");
        }

        $models3d->update($data);

        return redirect()->route('admin.models-3d.index')->with('success', 'Modello 3D aggiornato.');
    }

    public function destroy(Model3D $models3d)
    {
        foreach ($this->modelFileFields as $field) {
            $this->deleteFileIfExists($models3d->$field);
        }
        $this->deleteFileIfExists($models3d->thumbnail);
        $models3d->delete();

        return redirect()->route('admin.models-3d.index')->with('success', 'Modello 3D eliminato.');
    }
}

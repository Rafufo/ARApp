<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateModel3DRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('models_3d')?->id ?? $this->route('models_3d');

        return [
            'site_id'             => 'sometimes|required|exists:sites,id',
            'historical_phase_id' => 'nullable|exists:historical_phases,id',
            'title'               => 'sometimes|required|string|max:255',
            'slug'                => "nullable|string|max:255|unique:models_3d,slug,{$id}",
            'description'         => 'nullable|string',
            'file_glb'            => 'nullable|file|mimes:glb,gltf,usdz,fbx,zip|max:204800',
            'file_usdz'           => 'nullable|file|mimes:usdz,zip|max:204800',
            'file_fbx_original'   => 'nullable|file|mimes:fbx,zip,blend|max:204800',
            'source_file'         => 'nullable|file|mimes:fbx,zip,blend|max:204800',
            'thumbnail'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'version'             => 'nullable|string|max:50',
            'polygons_count'      => 'nullable|integer',
            'texture_size'        => 'nullable|string|max:50',
            'mobile_optimized'    => 'nullable|boolean',
            'draco_compressed'    => 'nullable|boolean',
            'scale_x'             => 'nullable|numeric',
            'scale_y'             => 'nullable|numeric',
            'scale_z'             => 'nullable|numeric',
            'default_opacity'     => 'nullable|numeric|between:0,1',
            'status'              => 'nullable|in:draft,published,archived',
            'is_active'           => 'nullable|boolean',
            'sort_order'          => 'nullable|integer',
        ];
    }
}

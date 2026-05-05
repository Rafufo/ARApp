<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'site_id'             => 'nullable|exists:sites,id',
            'historical_phase_id' => 'nullable|exists:historical_phases,id',
            'model_3d_id'         => 'nullable|exists:models_3d,id',
            'hotspot_id'          => 'nullable|exists:hotspots,id',
            'type'                => 'required|in:image,audio,video,document,archive_photo,historical_map,texture,other',
            'title'               => 'nullable|string|max:255',
            'description'         => 'nullable|string',
            'file'                => 'required|file|max:204800|mimes:jpg,jpeg,png,webp,mp3,wav,m4a,mp4,mov,webm,pdf,doc,docx,glb,gltf,usdz,fbx,zip',
            'sort_order'          => 'nullable|integer',
            'status'              => 'nullable|in:draft,published,archived',
        ];
    }
}

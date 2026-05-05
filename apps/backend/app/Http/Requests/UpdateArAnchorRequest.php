<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArAnchorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'site_id'             => 'sometimes|required|exists:sites,id',
            'historical_phase_id' => 'nullable|exists:historical_phases,id',
            'model_3d_id'         => 'nullable|exists:models_3d,id',
            'name'                => 'sometimes|required|string|max:255',
            'anchor_type'         => 'sometimes|required|in:image_marker,object_marker,geospatial,manual_alignment,plane_anchor,qr_marker,vps',
            'provider'            => 'nullable|string|max:255',
            'external_anchor_id'  => 'nullable|string|max:255',
            'latitude'            => 'nullable|numeric|between:-90,90',
            'longitude'           => 'nullable|numeric|between:-180,180',
            'altitude'            => 'nullable|numeric',
            'heading'             => 'nullable|numeric',
            'pitch'               => 'nullable|numeric',
            'roll'                => 'nullable|numeric',
            'position_x'          => 'nullable|numeric',
            'position_y'          => 'nullable|numeric',
            'position_z'          => 'nullable|numeric',
            'rotation_x'          => 'nullable|numeric',
            'rotation_y'          => 'nullable|numeric',
            'rotation_z'          => 'nullable|numeric',
            'scale_x'             => 'nullable|numeric',
            'scale_y'             => 'nullable|numeric',
            'scale_z'             => 'nullable|numeric',
            'marker_image'        => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'marker_width'        => 'nullable|numeric',
            'marker_height'       => 'nullable|numeric',
            'reference_object_file' => 'nullable|file|mimes:glb,gltf,usdz,fbx,zip|max:204800',
            'qr_value'            => 'nullable|string|max:255',
            'accuracy'            => 'nullable|numeric',
            'confidence'          => 'nullable|numeric|between:0,100',
            'calibration_data'    => 'nullable|array',
            'notes'               => 'nullable|string',
            'status'              => 'nullable|in:draft,published,archived',
            'is_active'           => 'nullable|boolean',
        ];
    }
}

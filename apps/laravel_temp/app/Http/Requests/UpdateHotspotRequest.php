<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHotspotRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'site_id'             => 'sometimes|required|exists:sites,id',
            'historical_phase_id' => 'nullable|exists:historical_phases,id',
            'model_3d_id'         => 'nullable|exists:models_3d,id',
            'title'               => 'sometimes|required|string|max:255',
            'description'         => 'nullable|string',
            'position_x'          => 'nullable|numeric',
            'position_y'          => 'nullable|numeric',
            'position_z'          => 'nullable|numeric',
            'icon'                => 'nullable|string|max:255',
            'media_type'          => 'nullable|string|max:50',
            'media_url'           => 'nullable|string|max:500',
            'sort_order'          => 'nullable|integer',
            'status'              => 'nullable|in:draft,published,archived',
            'is_active'           => 'nullable|boolean',
        ];
    }
}

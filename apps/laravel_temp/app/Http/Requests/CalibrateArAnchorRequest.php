<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalibrateArAnchorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'position_x'       => 'nullable|numeric',
            'position_y'       => 'nullable|numeric',
            'position_z'       => 'nullable|numeric',
            'rotation_x'       => 'nullable|numeric',
            'rotation_y'       => 'nullable|numeric',
            'rotation_z'       => 'nullable|numeric',
            'scale_x'          => 'nullable|numeric',
            'scale_y'          => 'nullable|numeric',
            'scale_z'          => 'nullable|numeric',
            'accuracy'         => 'nullable|numeric',
            'confidence'       => 'nullable|numeric|between:0,100',
            'calibration_data' => 'nullable|array',
        ];
    }
}

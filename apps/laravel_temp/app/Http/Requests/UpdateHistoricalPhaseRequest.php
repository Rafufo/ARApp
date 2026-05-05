<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHistoricalPhaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('historical_phase')?->id ?? $this->route('historical_phase');

        return [
            'site_id'            => 'sometimes|required|exists:sites,id',
            'title'              => 'sometimes|required|string|max:255',
            'slug'               => "nullable|string|max:255|unique:historical_phases,slug,{$id}",
            'period_label'       => 'nullable|string|max:255',
            'year_from'          => 'nullable|integer',
            'year_to'            => 'nullable|integer',
            'description'        => 'nullable|string',
            'historical_sources' => 'nullable|string',
            'color'              => 'nullable|string|max:50',
            'sort_order'         => 'nullable|integer',
            'status'             => 'nullable|in:draft,published,archived',
        ];
    }
}

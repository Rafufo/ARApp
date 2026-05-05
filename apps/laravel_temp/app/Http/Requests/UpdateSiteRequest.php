<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('site')?->id ?? $this->route('site');

        return [
            'name'              => 'sometimes|required|string|max:255',
            'slug'              => "sometimes|required|string|max:255|unique:sites,slug,{$id}",
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'historical_notes'  => 'nullable|string',
            'address'           => 'nullable|string|max:255',
            'city'              => 'nullable|string|max:255',
            'province'          => 'nullable|string|max:255',
            'region'            => 'nullable|string|max:255',
            'country'           => 'nullable|string|max:255',
            'latitude'          => 'nullable|numeric|between:-90,90',
            'longitude'         => 'nullable|numeric|between:-180,180',
            'altitude'          => 'nullable|numeric',
            'cover_image'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'status'            => 'nullable|in:draft,published,archived',
            'sort_order'        => 'nullable|integer',
            'has_ar_content'    => 'nullable|boolean',
        ];
    }
}

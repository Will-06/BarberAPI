<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHaircutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'featured_image_url' => 'required|url|max:500',
            'is_published' => 'boolean',
            'tags' => 'sometimes|array',
            'tags.*' => 'exists:tags,id',
            'images' => 'sometimes|array',
            'images.*' => 'url|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del corte es obligatorio',
            'featured_image_url.required' => 'La imagen principal es obligatoria',
            'featured_image_url.url' => 'La imagen principal debe ser una URL válida',
            'tags.*.exists' => 'Uno o más tags no existen en la base de datos',
            'images.*.url' => 'Las imágenes deben ser URLs válidas',
        ];
    }
}
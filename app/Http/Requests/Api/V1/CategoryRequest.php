<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category') ? $this->route('category')->id : null;

        return [
            'name' => 'required|string|max:255',
            'description' => 'sometimes|string|nullable',
            'slug' => 'required|string|unique:categories,slug,' . $categoryId,
            'parent_id' => 'sometimes|exists:categories,id|nullable',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Category name is required',
            'slug.required' => 'Slug is required',
            'slug.unique' => 'This slug is already in use',
            'parent_id.exists' => 'The selected parent category does not exist',
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'name' => trim(strip_tags($this->name ?? '')),
            'description' => trim(strip_tags($this->description ?? '')),
        ]);
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|required|string|max:255|unique:categories,name,' . $this->route('category'),
            'description' => 'nullable|string',
        ];
    }
}
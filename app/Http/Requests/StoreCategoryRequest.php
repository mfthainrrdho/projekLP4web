<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ];
    }
}
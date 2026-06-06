<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
        ];
    }
}
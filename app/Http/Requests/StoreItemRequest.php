<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    /**
     * Sanitasi input sebelum validasi
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'name' => trim(strip_tags($this->name ?? '')),
            'description' => trim(strip_tags($this->description ?? '')),
            // tambahkan field lain sesuai kolom di tabel items
        ]);
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
        ];
    }
}
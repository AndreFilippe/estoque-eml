<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . ($this->product?->id ?? 'NULL'),
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:book,item',
            'category' => 'nullable|string|max:255',
            // Se for livro
            'author' => 'required_if:type,book|nullable|string|max:255',
            'isbn' => 'required_if:type,book|nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
        ];
    }
}

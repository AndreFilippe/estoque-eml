<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'purchase_price' => 'nullable|numeric|min:0',
            'type' => 'required|in:entry,exit,adjustment',
            'origin' => 'required|string|max:255',
            'observation' => 'nullable|string',
        ];
    }
}

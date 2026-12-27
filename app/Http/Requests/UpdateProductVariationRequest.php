<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductVariationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $variation = $this->route('product_variation');

        return [
            'product_id' => ['required', 'exists:products,id'],

            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('product_variations', 'sku')->ignore($variation),
            ],

            'size' => ['nullable', 'string', 'max:50', 'required_without:color'],
            'color' => ['nullable', 'string', 'max:50', 'required_without:size'],

            'price' => ['required', 'numeric', 'min:0.01'],
            'discount_price' => ['nullable', 'numeric', 'min:0.01', 'lt:price'],

            'stock_quantity' => ['required', 'integer', 'min:0'],

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'is_active' => ['nullable', 'boolean'],
        ];
    }
}

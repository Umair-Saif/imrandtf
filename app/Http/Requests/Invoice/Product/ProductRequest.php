<?php

namespace App\Http\Requests\Invoice\Product;

use App\Http\Requests\CustomRule\MaxDigitsPrecision;
// use Illuminate\Contracts\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', new MaxDigitsPrecision(16)],
            'code' => ['nullable', 'max:50'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            // 'pallet_id' => ['required', 'regex:/^\d{4}\/\d{4}$/'], 
           'pallet_id' => [
    'required',
    'string',
    Rule::unique('products', 'pallet_id')->ignore($this->product?->id),
],

       'ddt_date' => [
    'required',
    'regex:/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/[0-9]{4}$/'
],
 'expiration_date' => [
    'required',
    'regex:/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/[0-9]{4}$/'
],
            'quantity_kg' => ['nullable', 'numeric', 'min:0'],
            'residual_quantity_kg' => ['nullable', 'numeric', 'min:0'],
            
        ];
    }
}

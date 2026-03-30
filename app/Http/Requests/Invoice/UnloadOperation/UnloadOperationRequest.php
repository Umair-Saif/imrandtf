<?php

namespace App\Http\Requests\Invoice\UnloadOperation;

use Illuminate\Foundation\Http\FormRequest;

class UnloadOperationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'owner_of_goods' => 'required|string|max:255',
            'customer_recipient_of_goods' => 'required|string|max:255',
             'pallet_id' => 'required|exists:products,pallet_id',
            // 'pallet_id' => 'required|string|max:50|unique:products,pallet_id',

            'batch_id' => 'required|string',
            // 'ddt_of_exit' => 'required|string',
            // 'ddt_date' => 'nullable|string',
            'current_num_colli' => 'nullable|integer|min:0',
            'current_quantity_kg' => 'nullable|numeric|min:0.00',

             'ddt_date' => [
    'required',
    'regex:/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/[0-9]{4}$/'
],
        ];
    }
}

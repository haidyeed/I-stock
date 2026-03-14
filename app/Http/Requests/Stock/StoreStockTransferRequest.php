<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockTransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'quantity' => 'required|integer|min:1',
            'from_warehouse_id' => 'required|exists:warehouses,id|different:to_warehouse_id',
            'to_warehouse_id' => 'nullable|exists:warehouses,id|prohibited_unless:type,stock_transferred',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'type' => ['required',
                Rule::in([
                    'stock_added',
                    'stock_transferred',
                    'stock_picked',
                    'stock_returned',
                    'stock_damaged',
                ]),
            ],
        ];
    }


    public function messages()
    {
        return [
            'type.in' => 'The type must be one of: stock_added, stock_transferred, stock_picked, stock_returned, or stock_damaged.',        ];
    }
}
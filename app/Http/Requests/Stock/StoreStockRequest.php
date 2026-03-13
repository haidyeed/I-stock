<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockRequest extends FormRequest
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
            'quantity' => 'required|integer|min:0',
            'warehouse_id' => 'required|exists:warehouses,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'inventory_item_id' => [
                'required',
                'exists:inventory_items,id',
                Rule::unique('stocks')
                    ->where(fn($query) => $query->where('warehouse_id', $this->warehouse_id)),
            ],
        ];
    }


    public function messages()
    {
        return [
            'inventory_item_id.unique' => 'The combination of warehouse and inventory item must be unique.',
        ];
    }
}
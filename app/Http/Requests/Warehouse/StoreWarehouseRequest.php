<?php

namespace App\Http\Requests\Warehouse;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWarehouseRequest extends FormRequest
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
            'location' => 'required|min:2|max:500',
            'status' => 'in:0,1',
            'order' => 'numeric|min:0',
            'name' => ['required','min:2','max:255',
                Rule::unique('warehouses')->where(function ($query) {
                    return $query->where('location', $this->location);
                }),
            ],
        ];
    }

    //custom messages
    public function messages()
    {
        return [
            'name.unique' => 'The combination of name and location must be unique.',
        ];
    }
}
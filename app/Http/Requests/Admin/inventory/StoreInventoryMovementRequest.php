<?php

namespace App\Http\Requests\Admin\inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryMovementRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjustment',
            'quantity'   => 'required|integer|min:1',
            'reference'  => 'nullable|string|max:2500',
        ];

        if ($this->isMethod('put')) {
            $validation['id']  = 'required|integer|exists:inventory_movements,id,deleted_at';
        }

        return $validation;
    }

    public function attributes()
    {
        return [
            'product_id'   => 'Producto',
            'type'         => 'Tipo',
            'quantity'     => 'Cantidad',
            'reference'    => 'Referencia',
        ];
    }
}

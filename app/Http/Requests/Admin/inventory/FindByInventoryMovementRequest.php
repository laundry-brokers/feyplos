<?php

namespace App\Http\Requests\Admin\inventory;

use Illuminate\Foundation\Http\FormRequest;

class FindByInventoryMovementRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id' => 'required|int|min:1|max:999999|exists:inventory_movements,id'
        ];
    }
}

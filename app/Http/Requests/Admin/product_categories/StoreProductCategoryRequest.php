<?php

namespace App\Http\Requests\Admin\product_categories;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        $validation = [
            'name'        => 'required|string|max:150|unique:products_categories,name',
            'description' => 'nullable|string|max:255',
            'user_id'     => 'nullable|integer|min:1|max:999'
        ];

        if($this->isMethod('put')) {
            $validation['id']   = 'required|int|min:1|max:999999|exists:products_categories,id,deleted_at,NULL';
            $validation['name'] = $validation['name'].",{$this->id}";
        }

        return $validation;
    }

    public function attributes() {
        return [
            'name'          => 'Nombre de la categoría',
            'description'   => 'Descripción',
        ];
    }
}

<?php

namespace App\Http\Requests\Admin\marks;

use Illuminate\Foundation\Http\FormRequest;

class StoreMarkRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'name'        => 'required|string|max:150|unique:products_categories,name',
            'description' => 'nullable|string|max:255',
            'logo_path'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'user_id'     => 'nullable|integer|min:1|max:999'
        ];

        if($this->isMethod('put')) {
            $validation['id']   = 'required|int|min:1|max:999999|exists:marks,id,deleted_at,NULL';
            $validation['name'] = $validation['name'].",{$this->id}";
        }

        return $validation;
    }

    public function attributes() {
        return [
            'name'          => 'Nombre de la marca',
            'description'   => 'Descripción',
        ];
    }
}

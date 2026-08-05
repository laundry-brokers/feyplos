<?php

namespace App\Http\Requests\Admin\roles;

use Illuminate\Foundation\Http\FormRequest;

class StoreRolesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'name' => 'required|unique:roles,name',
        ];

        if($this->isMethod('put')) {
            $validation['id']   = 'required|int|min:1|max:999999|exists:roles,id';
            $validation['name'] = $validation['name'].",{$this->id}";
        }

        return $validation;
    }

    public function attributes() {
        return [
            'name' => 'Nombre',    
        ];
    }
}

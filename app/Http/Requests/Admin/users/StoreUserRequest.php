<?php

namespace App\Http\Requests\Admin\users;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:6|confirmed',
            'role'           => 'required|exists:roles,name',
            'isActive'       => 'nullable|boolean',
        ];

        return $validation;
    }

    public function attributes() {
        return [
            'first_name' => 'Nombre', 
            'last_name'  => 'Apellidos', 
            'email'      => 'Correo electrónico',
            'password'   => 'Contraseña',
            'role'       => 'Rol de usuario',
            'isActive'   => 'Estado del usuario',
        ];
    }
}

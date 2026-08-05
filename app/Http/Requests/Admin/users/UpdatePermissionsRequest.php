<?php

namespace App\Http\Requests\Admin\users;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePermissionsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ];

        return $validation;
    }
}

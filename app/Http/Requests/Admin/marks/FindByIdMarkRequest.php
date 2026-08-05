<?php

namespace App\Http\Requests\Admin\marks;

use Illuminate\Foundation\Http\FormRequest;

class FindByIdMarkRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'id' => 'required|int|min:1|max:999999|exists:marks,id'
        ];
    }
}

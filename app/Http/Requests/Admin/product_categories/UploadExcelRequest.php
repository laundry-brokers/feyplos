<?php

namespace App\Http\Requests\Admin\product_categories;

use Illuminate\Foundation\Http\FormRequest;

class UploadExcelRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'excel-file' => 'required|file|mimes:xlsx,xls',
        ];

        return $validation;
    }

    public function attributes() {
        return [
            'excel-file' => 'Archivo de Excel',
        ];
    }
}

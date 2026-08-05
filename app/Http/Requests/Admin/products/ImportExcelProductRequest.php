<?php

namespace App\Http\Requests\Admin\products;

use Illuminate\Foundation\Http\FormRequest;

class ImportExcelProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'excel_file' => 'required|file|mimes:xlsx,xls',
        ];

        return $validation;
    }

    public function attributes() {
        return [
            'excel_file' => 'Archivo de Excel',
        ];
    }
}

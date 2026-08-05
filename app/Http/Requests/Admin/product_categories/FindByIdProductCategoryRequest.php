<?php

namespace App\Http\Requests\Admin\product_categories;

use Illuminate\Foundation\Http\FormRequest;

class FindByIdProductCategoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'id' => 'required|int|min:1|max:999999|exists:products_categories,id'
        ];
    }
}

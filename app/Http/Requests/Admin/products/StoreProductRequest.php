<?php

namespace App\Http\Requests\Admin\products;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'sku'                    => 'nullable|string|max:255|unique:products,sku',
            'name'                   => 'required|string|max:255',
            'wholesale_price'        => 'nullable|numeric|min:0',
            'available_for_delivery' => 'nullable|boolean',
            'currency'               => 'nullable|string|size:3',
            'price'                  => 'required|numeric|min:0',
            'mark_id'                => 'required|integer|exists:marks,id',
            'description'            => 'nullable|string|max:1000',
            'category_id'            => 'required|integer|exists:products_categories,id',
            'stock'                  => 'required|integer|min:0',
            'product_image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        if ($this->isMethod('put')) {
            $validation['id']  = 'required|integer|exists:products,id,deleted_at,NULL';
            $validation['sku'] = 'nullable|string|max:255|unique:products,sku,' . $this->id;
        }

        return $validation;
    }

    public function attributes()
    {
        return [
            'sku'                    => 'Código SKU',
            'name'                   => 'Nombre',
            'wholesale_price'        => 'Precio por mayoreo',
            'available_for_delivery' => 'Disponible para entrega',
            'currency'               => 'Moneda',
            'price'                  => 'Precio',
            'mark_id'                => 'Marca',
            'description'            => 'Descripción',
            'category_id'            => 'Categoría',
            'stock'                  => 'Cantidad',
            'product_image'          => 'Imagen del producto',
        ];
    }
}

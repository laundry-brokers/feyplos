<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProductsExport implements FromCollection, WithHeadings
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function headings(): array
    {
        return [
            'sku',
            'Producto',
            'Marca',
            'Descripción',
            'Divisa',
            'Categoría',
            'Precio',
            'Precio mayoreo',
            'Cantidad',
            'Disponible para entrega',
            'Imagen',
            'stock',
        ];
    }

    public function collection()
    {
        return $this->products->map(function ($product) {
            return [
                $product->sku,
                $product->name,
                $product->mark_name,
                $product->description,
                $product->currency,
                $product->category_name,
                number_format($product->price, 2),
                number_format($product->wholesale_price ?? 0, 2),
                $product->stock,
                $product->available_for_delivery ? 'Sí' : 'No',
                $product->product_image,
                $product->stock,
            ];
        });
    }
}

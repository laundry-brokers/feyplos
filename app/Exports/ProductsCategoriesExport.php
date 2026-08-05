<?php

namespace App\Exports;

use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsCategoriesExport implements FromCollection, WithHeadings
{
    protected $productsCategories;

    public function __construct($productsCategories)
    {
        $this->productsCategories = $productsCategories;
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
        ];
    }

    public function collection()
    {
        return $this->productsCategories;
    }
}

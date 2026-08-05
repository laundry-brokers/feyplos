<?php

namespace App\Imports;

use App\Models\Mark;
use App\Models\Product;
use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductsImport implements ToModel
{
    use Importable;

    protected $userId;
    public $skipped = [];

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function model(array $row)
    {
        if(empty($row[0]) || $row[0] === 'Modelo') return null;

        $mark = Mark::firstOrCreate(['name' => $row[1] ?? 'Sin marca']);
        $category = ProductCategory::firstOrCreate(['name' => substr($row[2] ?? 'General', 0, 255)]);

        $existingProduct = Product::where('model', $row[0])
            ->where('mark_id', $mark->id)
            ->where('category_id', $category->id)
            ->exists();

        if($existingProduct) {
            $this->skipped[] = $row['modelo'];
            return null;
        }

        return new Product([
            'model'         => $row[0],
            'mark_id'       => $mark->id,
            'moneda'        => $row[2],
            'description'   => $row[4],
            'category_id'   => $category->id,
            'price'         => $row[5],
            'stock'         => $row[6],
            'product_image' => null,
            'created_by_id' => $this->userId,
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductsCategoriesImport implements ToModel
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function model(array $row)
    {
        return new ProductCategory([
            'name' => $row[0],
            'description' => $row[1],
            'created_by_id' => $this->userId,
        ]);
    }
}

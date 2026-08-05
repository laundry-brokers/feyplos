<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends Model
{
    use SoftDeletes;

    protected $table = 'products_categories';
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    public $timestamp = true;

    public static function exportProductsCategoriesData()
    {
        return ProductCategory::select('name', 'description')
                                ->get();
    }

    public static function countProductsCategories()
    {
        return ProductCategory::count();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';
    protected $fillable = [
        'sku',
        'name',
        'wholesale_price',
        'available_for_delivery',
        'currency',
        'price',
        'mark_id',
        'description',
        'category_id',
        'stock',
        'product_image',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id',
    ];
    public $timestamps = true;

    public static function exportProductData()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                    ->join('products_categories', 'products.category_id', '=', 'products_categories.id')
                    ->select(
                        'products.sku',
                        'products.name',
                        'marks.name as mark_name',
                        'products.description',
                        'products.currency',
                        'products_categories.name as category_name',
                        'products.price',
                        'products.stock',
                        'products.wholesale_price',
                        'products.available_for_delivery',
                        'products.product_image'
                    )
                    ->orderBy('products.created_at', 'DESC')
                    ->get();
    }

    public function relatedProducts($limit = 4)
    {
        return self::where('category_id', $this->category_id)
                    ->where('id', '!=', $this->id)
                    ->take($limit)
                    ->get();
    }

    public static function getByBrandDexter()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                       ->select(
                            'products.product_image',
                            'products.model',
                            'products.description',
                            'products.price',
                        )
                        ->where('marks.name', 'DEXTER')
                        ->get();
    }

    public static function getByBrandLG()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                       ->select(
                            'products.product_image',
                            'products.model',
                            'products.description',
                            'products.price',
                       )
                       ->where('marks.name', 'LG')
                       ->get();
    }

    public static function getByBrandFagor()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                       ->select(
                            'products.product_image',
                            'products.model',
                            'products.description',
                            'products.price',
                       )
                       ->where('marks.name', 'FAGOR')
                       ->get();
    }

    public static function getByBrandMaytag()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                       ->select(
                            'products.product_image',
                            'products.model',
                            'products.description',
                            'products.price',
                       )
                       ->where('marks.name', 'MAYTAG')
                       ->get();
    }

    public static function latestWithMark()
    {
        return Product::join('marks', 'products.mark_id', '=', 'marks.id')
                    ->select(
                        'products.*',
                        'marks.name AS mark_name'
                    )
                    ->orderByDesc('products.created_at')
                    ->limit(10)
                    ->get();
    }


    public static function countProducts()
    {
        return Product::count();
    }

    public function mark()
    {
        return $this->belongsTo(Mark::class);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function PartNumbers()
    {
        return $this->hasMany(PartNumber::class);
    }
}

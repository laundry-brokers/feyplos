<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mark extends Model
{
    use SoftDeletes;

    protected $table = 'marks';
    protected $fillable = [
        'name',
        'description',
        'logo_path',
        'created_by_id',
        'updated_by_id',
        'deleted_by_id'
    ];
    public $timestamps = true;

    public static function exportMarksData()
    {
        return Mark::select('name', 'description')
                    ->get();
    }

    static public function showMarksWithProducts($id) 
    {
        return Mark::join('products', 'products.mark_id', '=', 'marks.id')
                    ->select(
                        'marks.id',
                        'marks.name AS mark_name',
                        'products.name AS product_name',
                        'products.price',
                        'products.product_image',
                        'products.sku'
                    )
                    ->where('marks.id', $id)
                    ->get();
    }

    public static function countMarks()
    {
        return Mark::count();
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'mark_id');
    }
}

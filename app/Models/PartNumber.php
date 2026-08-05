<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartNumber extends Model
{
    use SoftDeletes;

    protected $table = 'part_numbers';
    protected $fillable = [
        'product_id',
        'number',
        'created_by_id',
    ];
    public $timestamps = true;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

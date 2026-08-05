<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Analytic extends Model
{
    use SoftDeletes;

    protected $table = 'analytics';
    protected $fillable = [
        'url_id',
        'ip_address',
        'device',
        'browser',
        'platform',
        'country',
        'city',
        'user_id',
        'created_by_id',
    ];
    public $timestamp = true;

    public function url()
    {
        return $this->belongsTo(Url::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $table = 'orders';
    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'email', 'phone',
        'street_address', 'postal_code', 'city', 'state', 'country',
        'total', 'stripe_payment_id'
    ];
    public $timestamps = true;

    static public function customerOrdersWithUser(int $id)
    {
        return Order::join('order_items', 'order_items.order_id', '=', 'orders.id')
                      ->join('products', 'products.id', 'order_items.product_id')
                      ->join('users', 'orders.user_id', '=', 'users.id')
                      ->select(
                        'orders.id',
                        'orders.first_name', 
                        'orders.last_name', 
                        'orders.email', 
                        'orders.phone', 
                        'orders.street_address', 
                        'orders.postal_code', 
                        'orders.city', 
                        'orders.state', 
                        'orders.country', 
                        'order_items.product_name', 
                        'order_items.category_name', 
                        'order_items.brand_name', 
                        'order_items.price', 
                        'order_items.quantity',
                      )
                      ->where('orders.user_id', $id)
                      ->get();
    }

    public static function countOrders()
    {
        return Order::count();
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

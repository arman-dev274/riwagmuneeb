<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['email',
    'frist_name',
    'last_name',
    'address',
    'city',
    'phone',
    'subtotal',
    'shipping',
    'discount',
    'total',
    'payment_method',
    'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

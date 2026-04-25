<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
    'product_id',
    'stock',
    'color',
    'discount_price',
    'size',
    ];
        public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

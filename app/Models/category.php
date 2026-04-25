<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['name', 'product_id'];

    protected $casts = [
        'product_id' => 'array',
    ];
    public function products() {
        return $this->belongsToMany(Product::class);
    }
}

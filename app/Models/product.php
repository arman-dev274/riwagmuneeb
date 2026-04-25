<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = ['product_name',
    'category_id',
    'text',
    'vendor',
    'price',
    'product_id'];

    public function images(){
        return $this->hasMany(product_image::class);
    }
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
    public function category(){
        return $this->belongsTo(titles::class,'category_id');
    }
}

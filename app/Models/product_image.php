<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product_image extends Model
{
    protected $fillable = [
    'img_path',
    'product_id'];
    
    public function product(){
        return $this->belongsTo(product_images::class);
    }
}

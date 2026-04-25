<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class titles extends Model
{
    protected $fillable = [
    'image',
    'type',
    'text'];
    
     public function product(){
        return $this->hasMany(product::class, 'category');
    }
  
}

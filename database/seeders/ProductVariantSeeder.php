<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductVariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('product_variants')->insert([
            [
            'stock'          => 5,
            'color'         => 'blue',
            'size'           => 'small',
            'product_id'     => '1',
            'discount_price'=>'4599'
            ],[
                
            'stock'          => 4,
            'color'         => 'blue',
            'size'           => 'medium',
            'product_id'     => '1',
            'discount_price'=>'4599'
            ],[
            'stock'          => 7,
            'color'         => 'blue',
            'size'           => 'large',
            'product_id'     => '1',
            'discount_price'=>'4630'
            ],[
                
            'stock'          => 4,
            'color'         => 'blue',
            'size'           => 'x large',
            'product_id'     => '1',
            'discount_price'=>'4750'
            ],
            [
            'stock'          => 1,
            'color'         => "black",
            'size'           => 'small',
            'product_id'     => '1',
            'discount_price'=>'4599'
            ],[
                
            'stock'          => 2,
            'color'         => "black",
            'size'           => 'medium',
            'product_id'     => '1',
            'discount_price'=>'4599'
            ],
            [
            'stock'          => 8,
            'color'         => "black",
            'size'           => 'large',
            'product_id'     => '1',
            'discount_price'=>'4630'
            ],[
                
            'stock'          => 4,
            'color'         => "black",
            'size'           => 'x large',
            'product_id'     => '1',
            'discount_price'=>'4750'
            ],[
                
            'stock'          => 4,
            'color'         => 'red',
            'size'           => 'small',
            'product_id'     => '2',
            'discount_price' => '2799'
            ],[
            'stock'          => 5,
            'color'         => 'red',
            'size'           => 'medium',
            'product_id'     => '1',
            'discount_price'=>'4599'
            ],[
                
            'stock'          => 4,
            'color'         => 'red',
            'size'           => 'large',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],[
            'stock'          => 5,
            'color'         => 'blue',
            'size'           => 'small',
            'product_id'     => '2',
            'discount_price' => '3499'
            ],[
                
            'stock'          => 4,
            'color'         => 'blue',
            'size'           => 'medium',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],
            [
            'stock'          => 7,
            'color'         => 'blue',
            'size'           => 'large',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],[
                
            'stock'          => 4,
            'color'         => 'blue',
            'size'           => 'x large',
            'product_id'     => '2',
            'discount_price' => '4199'
            ],[
            'stock'          => 6,
            'color'         => 'blue',
            'size'           => 'xx large',
            'product_id'     => '2',
            'discount_price' => '4399'
            ],
            [
            'stock'          => 2,
            'color'         => "black",
            'size'           => 'small',
            'product_id'     => '2',
            'discount_price' => '2799'
            ],[
                
            'stock'          => 2,
            'color'         => "black",
            'size'           => 'medium',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],
            [
            'stock'          => 8,
            'color'         => "black",
            'size'           => 'large',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],[
                
            'stock'          => 4,
            'color'         => "black",
            'size'           => 'x large',
            'product_id'     => '2',
            'discount_price' => '4199'
            ],[
            'stock'          => 5,
            'color'         => "black",
            'size'           => 'xx large',
            'product_id'     => '2',
            'discount_price' => '4399'
            ],[
                
            'stock'          => 4,
            'color'         => 'red',
            'size'           => 'small',
            'product_id'     => '2',
            'discount_price' => '2799'
            ],[
            'stock'          => 5,
            'color'         => 'red',
            'size'           => 'medium',
            'product_id'     => '2',
            'discount_price' => '3999'
            ],[
                
            'stock'          => 4,
            'color'         => 'red',
            'size'           => 'large',
            'product_id'     => '2',
            'discount_price' => '3999'
            ]
        ]);
    }
}

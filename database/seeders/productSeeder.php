<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class productSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Product::create([
            'product_name'   => 'Maroon Suti Suit',
            'vendor'         => 'Riwaaj',
            'text'           => 'High quality stitched suti suit for summer.',
            'category_id'       => 1,
            'price'          => 10000,
        ]);

        Product::create([
            'product_name'   => 'Cotton Casual Wear',
            'vendor'         => 'Riwaaj',
            'text'           => 'Comfortable daily wear cotton dress.',
            'category_id'       => 1,
            'price'          => 8000,
        ]);
    }
}

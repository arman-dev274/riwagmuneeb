<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\product_image;
use Illuminate\Support\Facades\DB;


class productImg extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('product_images')->insert([
            [
            'product_id'          => 1,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ],[
            'product_id'          => 1,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ],[
            'product_id'          => 1,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ],[
            'product_id'          => 1,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ],[
            'product_id'          => 2,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FC994F79-3A6E-4E56-9B85-F69D5E207A61.jpg',
            ],[
            'product_id'          => 2,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ],[
            'product_id'          => 2,
            'img_path'     => '//smhaccessories.co/cdn/shop/files/FE1247BB-5CC3-472B-BAD4-719F6E2CADD8.jpg',
            ]

        ]);
    }
}

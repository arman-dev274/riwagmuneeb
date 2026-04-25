<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class imageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('images')->insert([
            [
                'description'=>'Main Images',
                'image_path'=>'//smhaccessories.co/cdn/shop/files/SMH_ACCESSORIES_1.jpg',
                'mob_img'=>'//smhaccessories.co/cdn/shop/files/SMH_ACCESSORIES_375_x_530_px.jpg',
            ],
            [
                'description'=>'Main Images',
                'image_path'=>'//smhaccessories.co/cdn/shop/files/2_c8fbf9fe-8ff3-455f-8ac3-2a3ebee127ae.jpg',
                'mob_img'=>'//smhaccessories.co/cdn/shop/files/2_9f9c0fda-5f8f-4c11-9086-d6d2effddef5.jpg',

            ]
        ]);
    }
}

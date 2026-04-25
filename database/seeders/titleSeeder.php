<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class titleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('titles')->insert([
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/2_1.jpg',
                'text'  => 'Farshi Shalwar',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/FB_IMG_1725028550035_07620aeb-504d-480d-970d-0feb3514e0f4.jpg',
                'text'  => 'Sale 25',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/19A5499C-3E9D-49E1-AFA8-7900BB6B5418.jpg',
                'text'  => 'Collections',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/826D9E86-658C-46C4-9843-BA73544F0CD3.jpg',
                'text'  => 'Articles Under 2990',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/FB_IMG_1725028556509.jpg',
                'text'  => 'Shoes',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/FB_IMG_1728033911888.jpg',
                'text'  => 'Contact',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/image00005-1.jpg',
                'text'  => 'Contact',
            ],
            [
                'type'  => 'top_navbar',
                'image' => '//smhaccessories.co/cdn/shop/files/FB_IMG_1725106577573.jpg',
                'text'  => 'Contact',
            ],
        ]);
    }
}

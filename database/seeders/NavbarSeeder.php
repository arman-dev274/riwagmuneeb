<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NavbarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('navbars')->insert([
            ['name' => 'FARSHI SHALWAR'],
            ['name' => 'SALE 25'],
            ['name' => 'COLLECTIONS'],
            ['name' => 'ARTICLES UNDER 2990'],
            ['name' => 'BED SHEET'],
            ['name' => 'CONTACT'],
        ]);
    }
}

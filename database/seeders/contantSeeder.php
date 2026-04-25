<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class contantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contants')->insert([
            [
                'location'=>'Delivery Charges',
                'text'=>'Delivery Charges 299/- PKR'
            ], [
                'location'=>'Revewie Heading',
                'text'=>'Happy Clients'
            ], [
                'location'=>'Fast and Quick Shipping',
                'text'=>'Our fast shipping service ensures that your order reaches you quickly and efficiently.'
            ], [
                'location'=>' One Click Checkout ',
                'text'=>'Our one-click checkout feature makes shopping easier than ever! With just a single click,'
            ], [
                'location'=>' Secure Payment ',
                'text'=>'Our one-click checkout feature makes shopping easier than ever! With just a single click,'
            ]
        ]);
    }
}

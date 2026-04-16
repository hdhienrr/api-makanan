<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
             DB::table('order_items')->insert([
        [
            'order_id' => 1,
            'makanan_id' => 1,
            'banyak' => 2,
            'harga' => 15000,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'order_id' => 1,
            'makanan_id' => 2,
            'banyak' => 1,
            'harga' => 12000,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    }
}

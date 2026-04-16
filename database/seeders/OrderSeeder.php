<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('orders')->insert([
        [
            'id' => 1,
            'user_id' => 1,
            'total_harga' => 42000,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
    }
}

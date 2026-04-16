<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MakananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('makanan')->insert([
            [
                'id' => 1,
                'nama' => 'Nasi Goreng',
                'harga' => 15000,
                'deskripsi' => 'Nasi goreng spesial',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'nama' => 'Ayam Geprek',
                'harga' => 12000,
                'deskripsi' => 'Ayam geprek pedas',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'nama' => 'Es Teh',
                'harga' => 5000,
                'deskripsi' => 'Minuman segar',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}

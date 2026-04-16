<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MakananController extends Controller
{
        public function index()
        {
            return DB::table('makanan')->get();
        }
        public function show($id)
        {
            return DB::table('makanan')->where('id', $id)->first();
        }
        public function store(Request $request)
        {
            DB::table('makanan')->insert([
                'nama' => $request->nama,
                'harga' => $request->harga,
                'deskripsi' => $request->deskripsi,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return ['message' => 'berhasil tambah'];
        }
        public function update(Request $request, $id)
        {
            DB::table('makanan')->where('id', $id)->update([
                'nama' => $request->nama,
                'harga' => $request->harga,
                'deskripsi' => $request->deskripsi,
                'updated_at' => now()
            ]);
            return ['message' => 'berhasil update'];
        }
        public function destroy($id)
        {
            DB::table('makanan')->where('id', $id)->delete();
            return ['message' => 'berhasil hapus'];
    }
}

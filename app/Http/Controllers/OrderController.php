<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name')
            ->get();
    }
    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        $items = DB::table('order_items')
            ->join('makanan', 'order_items.makanan_id', '=', 'makanan.id')
            ->where('order_items.order_id', $id)
            ->select('makanan.nama', 'order_items.banyak', 'order_items.harga')
            ->get();
        return [
            'order' => $order,
            'items' => $items
        ];
    }
}

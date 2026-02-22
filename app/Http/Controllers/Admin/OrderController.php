<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Mengambil data pesanan beserta detail item dan nama produknya (Eager Loading agar cepat)
        $orders = Order::with('orderItems.product')->latest()->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }
}

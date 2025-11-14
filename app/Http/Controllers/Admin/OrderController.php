<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::with(['user', 'orderItems.product'])
        ->latest()
        ->paginate(10);
    return view('admin.orders.index', compact('orders'));
}


public function update(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,shipped,delivered,cancelled',
    ]);

    $order->update([
        'status' => $request->status,
    ]);

    return redirect()->route('admin.orders.index')
        ->with('success', 'Status pesanan berhasil diperbarui.');
}

}



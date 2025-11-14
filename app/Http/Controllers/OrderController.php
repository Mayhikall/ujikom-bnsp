<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan dashboard dengan daftar order user
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                       ->latest()
                       ->with('orderItems.product')
                       ->get();

        return view('dashboard', compact('orders'));
    }

    // Membatalkan order jika status masih pending/processing
    public function cancel(Order $order)
    {
        // Pastikan order ini milik user yang login
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (in_array($order->status, ['Pending', 'Processing'])) {
            $order->update(['status' => 'Cancelled']);
            return redirect()->route('dashboard')->with('success', 'Order berhasil dibatalkan.');
        }

        return redirect()->route('dashboard')->with('error', 'Order sudah diproses, tidak bisa dibatalkan.');
    }
}

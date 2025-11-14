<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\OrderInvoiceMail;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tambahkan method index() yang missing
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $total = 0;
        
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
{
    $cartItems = session()->get('cart', []);
    
    if (empty($cartItems)) {
        return redirect()->back()->with('error', 'Your cart is empty!');
    }
    
    $totalAmount = 0;
    foreach ($cartItems as $id => $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
    
    $order = Order::create([
        'user_id' => Auth::id(),
        'total_amount' => $totalAmount,
        'payment_method' => $request->payment_method,
        'status' => 'Pending',
    ]);
    
    foreach ($cartItems as $id => $item) {
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $id,
            'quantity' => $item['quantity'],
            'price_per_item' => $item['price'],
        ]);
    }
    
    session()->forget('cart');
    
    $pdf = Pdf::loadView('pdf.invoice', compact('order'));

    // Kirim email dengan PDF terlampir
    Mail::to($order->user->email)->send(new OrderInvoiceMail($order, $pdf));
    
    // Simpan flash message terlebih dahulu
    session()->flash('success', 'Order placed successfully!');
    
    // Kembalikan response download dan redirect
    return $pdf->download('invoice-'.$order->id.'.pdf')
               ->withHeaders([
                   'Refresh' => '0;url=' . route('orders.success', $order->id)
               ]);
}
    
    public function success(Order $order)
    {
        return view('orders.success', compact('order'));
    }
}
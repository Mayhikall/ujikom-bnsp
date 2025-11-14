<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Order;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Form create feedback untuk order tertentu.
     */
    public function create(Order $order)
    {
        return view('feedback.create', compact('order'));
    }

    /**
     * Simpan feedback dari user.
     */
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Feedback::create([
            'order_id' => $order->id,
            'user_id'  => auth()->id(),
            'rating'   => $request->rating,
            'comment'  => $request->comment,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Terima kasih! Feedback berhasil dikirim.');
    }
}

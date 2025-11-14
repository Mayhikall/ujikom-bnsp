<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopRequest;
use Illuminate\Http\Request;

class ShopRequestController extends Controller
{
    // List request untuk admin
    public function index()
    {
        $requests = ShopRequest::with('user')->latest()->get();
        return view('admin.shop_requests.index', compact('requests'));
    }

    // Approve
    public function approve($id)
    {
        $request = ShopRequest::findOrFail($id);
        $request->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'Shop request approved.');
    }

    // Reject
    public function reject($id)
    {
        $request = ShopRequest::findOrFail($id);
        $request->update(['status' => 'rejected']);

        return redirect()->back()->with('error', 'Shop request rejected.');
    }
}

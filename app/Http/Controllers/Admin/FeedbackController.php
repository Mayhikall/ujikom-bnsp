<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    /**
     * Tampilkan semua feedback.
     */
    public function index()
    {
        $feedbacks = Feedback::with(['user', 'order'])->latest()->paginate(10);

        return view('admin.feedbacks.index', compact('feedbacks'));
    }


}

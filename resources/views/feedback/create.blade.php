@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-10">
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-lg">
        <!-- Judul -->
        <h2 class="text-2xl font-bold text-center text-green-600 mb-6">
            Feedback Order #{{ $order->id }}
        </h2>

        <!-- Form -->
        <form action="{{ route('feedback.store', $order->id) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Rating -->
            <div>
    <label class="block font-semibold text-gray-700 mb-2">Rating</label>
    <div class="flex flex-row-reverse justify-center gap-3 text-4xl cursor-pointer star-rating">
        @for($i = 5; $i >= 1; $i--)
            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="hidden peer peer-star{{ $i }}" required>
            <label for="star{{ $i }}" 
                   class="star text-gray-300 hover:text-green-500 peer-checked:text-green-600 transition-colors">
                ★
            </label>
        @endfor
    </div>
</div>


            <!-- Comment -->
            <div>
                <label for="comment" class="block font-semibold text-gray-700 mb-2">Komentar (opsional)</label>
                <textarea name="comment" id="comment" rows="4"
                          class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-green-400 focus:border-green-400 transition"></textarea>
            </div>

            <!-- Button -->
            <div class="text-center">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-full transition">
                    Kirim Feedback
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Extra CSS untuk hover & checked effect --}}
<style>
    /* Hover cascade bintang (RTL trick manual di Tailwind susah) */
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #22c55e !important; /* hijau Tailwind 500 */
    }
</style>
@endsection

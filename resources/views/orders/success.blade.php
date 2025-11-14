@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-8 text-center max-w-2xl mx-auto">
    <div class="text-green-500 mb-6">
        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
    </div>
    
    <h1 class="text-3xl font-bold mb-4">Order Confirmed!</h1>
    <p class="text-gray-600 mb-6">Thank you for your purchase. Your order has been placed successfully.</p>
    
    <div class="bg-gray-100 p-4 rounded-lg mb-6">
        <p class="font-medium">Order ID: <span class="text-blue-600">#{{ $order->id }}</span></p>
        <p class="text-gray-600">We've sent a confirmation email with your order details.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('report.invoice', $order) }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Download Invoice
        </a>
        <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-800 px-6 py-2 rounded hover:bg-gray-300">
            Continue Shopping
        </a>
    </div>
</div>
@endsection
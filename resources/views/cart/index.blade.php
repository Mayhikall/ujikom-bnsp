@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Shopping Cart</h1>

@if(count($cartItems) > 0)
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-3 px-4 text-left">Product</th>
                <th class="py-3 px-4 text-left">Price</th>
                <th class="py-3 px-4 text-left">Quantity</th>
                <th class="py-3 px-4 text-left">Total</th>
                <th class="py-3 px-4 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $id => $item)
            <tr class="border-t">
                <td class="py-4 px-4">
                    <div class="flex items-center">
                        <img src="{{ asset('storage/' . $item['image_url']) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4">
                            <h3 class="font-medium">{{ $item['name'] }}</h3>
                        </div>
                    </div>
                </td>
                <td class="py-4 px-4">
                    Rp. {{ number_format($item['price'], 0, ',', '.') }}
                </td>
                <td class="py-4 px-4">
                    <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                        @csrf
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 border rounded py-1 px-2">
                        <button type="submit" class="ml-2 bg-green-100 text-green-600 px-2 py-1 rounded text-sm hover:bg-green-200">Update</button>
                    </form>
                </td>
                <td class="py-4 px-4">
                    Rp. {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                </td>
                <td class="py-4 px-4">
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6 bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold mb-4">Order Summary</h2>
    <div class="flex justify-between mb-2">
        <span>Subtotal:</span>
        <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
    </div>
    <div class="flex justify-between font-bold text-lg mt-4 pt-4 border-t">
        <span>Total:</span>
        <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
    </div>
    
    <div class="mt-6">
        @auth
            <a href="{{ route('checkout.index') }}" class="block w-full bg-green-600 text-white text-center py-3 rounded hover:bg-green-700">
                Proceed to Checkout
            </a>
        @else
            <a href="{{ route('login') }}" class="block w-full bg-green-600 text-white text-center py-3 rounded hover:bg-green-700">
                Login to Checkout
            </a>
        @endauth
    </div>
</div>
@else
<div class="bg-white rounded-lg shadow-md p-8 text-center">
    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
    </svg>
    <h2 class="text-xl font-bold mb-2">Your cart is empty</h2>
    <p class="text-gray-600 mb-4">Add some products to your cart to continue shopping</p>
    <a href="{{ route('products.index') }}" class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
        Continue Shopping
    </a>
</div>
@endif
@endsection
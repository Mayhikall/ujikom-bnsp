@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Checkout</h1>

<div class="flex flex-col md:flex-row gap-8">
    <div class="w-full md:w-2/3">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold mb-4">Shipping Information</h2>
            
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2" for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" class="w-full border rounded py-2 px-3" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" class="w-full border rounded py-2 px-3" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="address">Address</label>
                    <textarea id="address" name="address" class="w-full border rounded py-2 px-3" required>{{ auth()->user()->address }}</textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2" for="city">City</label>
                        <input type="text" id="city" name="city" value="{{ auth()->user()->city }}" class="w-full border rounded py-2 px-3" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2" for="contact_no">Contact Number</label>
                        <input type="text" id="contact_no" name="contact_no" value="{{ auth()->user()->contact_no }}" class="w-full border rounded py-2 px-3" required>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-medium mb-3">Payment Method</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <input type="radio" id="prepaid" name="payment_method" value="Prepaid" class="mr-2" checked>
                            <label for="prepaid">Prepaid</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="postpaid" name="payment_method" value="Postpaid" class="mr-2">
                            <label for="postpaid">Postpaid</label>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700">
                    Place Order
                </button>
            </form>
        </div>
    </div>
    
    <div class="w-full md:w-1/3">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Order Summary</h2>
            
            @foreach($cartItems as $id => $item)
            <div class="flex justify-between mb-3">
                <div>
                    <h3 class="font-medium">{{ $item['name'] }}</h3>
                    <p class="text-gray-600 text-sm">Qty: {{ $item['quantity'] }}</p>
                </div>
                <span>
                    Rp. {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                </span>
            </div>
            @endforeach
            
            <div class="border-t pt-3 mt-3">
                <div class="flex justify-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between font-bold text-lg mt-2 pt-2 border-t">
                    <span>Total:</span>
                    <span>Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

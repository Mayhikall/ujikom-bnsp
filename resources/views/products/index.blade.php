@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row gap-8">
    <!-- Sidebar for categories -->
    <div class="w-full md:w-1/4 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Categories</h2>
        <ul class="space-y-2">
            <li>
                <a href="{{ route('products.index') }}" class="block py-2 px-4 rounded {{ !$selectedCategory ? 'bg-green-100 text-green-600' : 'hover:bg-gray-100' }}">
                    All Products
                </a>
            </li>
            @foreach($categories as $category)
            <li>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="block py-2 px-4 rounded {{ $selectedCategory == $category->slug ? 'bg-green-100 text-green-600' : 'hover:bg-gray-100' }}">
                    {{ $category->name }}
                </a>
            </li>
            @endforeach
        </ul>
    </div>

    <!-- Product grid -->
    <div class="w-full md:w-3/4">
        <h1 class="text-2xl font-bold mb-6">Medical Equipment</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="{{ asset('storage/' . $product->image_url) }}" 
     alt="{{ $product->name }}" 
     class="w-full h-48 object-cover">

                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 80) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-green-600">Rp. {{ number_format($product->price, 0, ',', '.') }}</span>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
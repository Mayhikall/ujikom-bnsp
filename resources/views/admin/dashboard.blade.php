@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-green-700 mb-6">Admin Dashboard</h1>
    <p class="text-gray-700 mb-8">
        Selamat datang, <span class="font-semibold">{{ Auth::user()->name }}</span>! 
        Anda login sebagai <strong class="text-green-600">Admin</strong>.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Kelola Produk -->
        <a href="{{ route('admin.products.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Kelola Produk</h2>
                    <p class="text-sm text-gray-500">Tambah, edit, dan hapus produk</p>
                </div>
            </div>
        </a>

        <!-- Kelola Kategori -->
        <a href="{{ route('admin.categories.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-tags text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Kelola Kategori</h2>
                    <p class="text-sm text-gray-500">Atur kategori produk</p>
                </div>
            </div>
        </a>

        <!-- Kelola User -->
        <a href="{{ route('admin.users.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Kelola User</h2>
                    <p class="text-sm text-gray-500">Manajemen akun user</p>
                </div>
            </div>
        </a>

        <!-- Kelola Pesanan -->
        <a href="{{ route('admin.orders.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Kelola Pesanan</h2>
                    <p class="text-sm text-gray-500">Lihat & update pesanan</p>
                </div>
            </div>
        </a>

        <!-- Kelola Feedback -->
        <a href="{{ route('admin.feedbacks.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-comments text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Kelola Feedback</h2>
                    <p class="text-sm text-gray-500">Pantau ulasan user</p>
                </div>
            </div>
        </a>

        <!-- Permintaan Toko -->
        <a href="{{ route('admin.shop_requests.index') }}" 
           class="p-6 bg-white border border-green-200 rounded-xl shadow hover:bg-green-50 hover:shadow-lg transition duration-200">
            <div class="flex items-center space-x-4">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-store text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-green-700">Permintaan Toko</h2>
                    <p class="text-sm text-gray-500">Kelola request toko baru</p>
                </div>
            </div>
        </a>

    </div>
</div>
@endsection

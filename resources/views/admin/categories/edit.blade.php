@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Kategori</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5 bg-white p-6 rounded-lg shadow">
        @csrf 
        @method('PUT')

        {{-- Nama Kategori --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
            <input type="text" name="name" id="name" 
                   class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 text-sm"
                   required value="{{ old('name', $category->name) }}">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center gap-3">
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                Update
            </button>
            <a href="{{ route('admin.categories.index') }}" 
               class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-lg hover:bg-gray-300 transition">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection

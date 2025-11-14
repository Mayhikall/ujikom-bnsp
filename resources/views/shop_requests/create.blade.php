@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6">Ajukan Toko Baru</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('shop-requests.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label for="shop_name" class="block text-sm font-medium text-gray-700">Nama Toko</label>
            <input type="text" name="shop_name" id="shop_name"
                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                   required>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 focus:outline-none">
                Kirim Permintaan
            </button>
        </div>
    </form>
</div>
@endsection

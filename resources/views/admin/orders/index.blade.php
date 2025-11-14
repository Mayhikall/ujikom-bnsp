@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Daftar Pesanan</h1>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">ID</th>
                    <th class="border px-3 py-2">Pelanggan</th>
                    <th class="border px-3 py-2">Produk</th>
                    <th class="border px-3 py-2">Total</th>
                    <th class="border px-3 py-2">Metode</th>
                    <th class="border px-3 py-2">Status</th>
                    <th class="border px-3 py-2">Update Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="border px-3 py-2 text-center">#{{ $order->id }}</td>
                        <td class="border px-3 py-2">
                            <div class="font-medium">{{ $order->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                        </td>
                        <td class="border px-3 py-2">
                            <ul class="list-disc list-inside text-xs">
                                @foreach($order->orderItems as $item)
                                    <li>
                                        {{ $item->product->name ?? 'Produk tidak ditemukan' }} × {{ $item->quantity }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border px-3 py-2 text-right">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="border px-3 py-2 text-center">
                            {{ ucfirst($order->payment_method) }}
                        </td>
                        <td class="border px-3 py-2 text-center">
                            <span class="px-2 py-1 rounded text-sm
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($order->status == 'shipped') bg-blue-100 text-blue-700
                                @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                @elseif($order->status == 'cancelled') bg-red-100 text-red-700
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="border px-3 py-2 text-center">
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="status"
                                    class="rounded border-gray-300 text-xs focus:ring-blue-500 focus:border-blue-500">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit"
                                    class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">Tidak ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection

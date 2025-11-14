@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Feedback</h1>
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Rating</th>
                    <th class="px-4 py-3">Komentar</th>
                    <th class="px-4 py-3">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feedbacks as $index => $fb)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $feedbacks->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $fb->user->name ?? '-' }}
                        </td>
                        <td class="px-4 py-3">
                            @if($fb->order && $fb->order->orderItems->count())
                                <ul class="list-disc list-inside text-gray-700">
                                    @foreach($fb->order->orderItems as $item)
                                        <li>{{ $item->product->name ?? '-' }} (x{{ $item->quantity }})</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $fb->rating }}/5</td>
                        <td class="px-4 py-3">{{ Str::limit($fb->comment, 50) }}</td>
                        <td class="px-4 py-3">{{ $fb->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Belum ada feedback.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $feedbacks->links() }}
    </div>
</div>
@endsection

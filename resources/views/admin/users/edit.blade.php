@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4">Edit User</h1>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block">Nama</label>
            <input type="text" name="name" value="{{ $user->name }}" class="border p-2 w-full" required>
        </div>
        <div class="mb-4">
            <label class="block">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="border p-2 w-full" required>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection

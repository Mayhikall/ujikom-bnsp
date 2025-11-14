@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    <h2 class="text-2xl font-bold mb-6">Edit Profil</h2>

    @if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
        {{ session('success') }}
    </div>
    @endif


    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PATCH')
        {{-- Name --}}
        <div class="mb-4">
            <label class="block">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2">
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div class="mb-4">
            <label class="block">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2">
            @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Date of Birth --}}
        <div class="mb-4">
            <label class="block">Tanggal Lahir</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
        </div>

        {{-- Gender --}}
        <div class="mb-4">
            <label class="block">Gender</label>
            <select name="gender" class="w-full border rounded px-3 py-2">
                <option value="">--Pilih--</option>
                <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        {{-- Address --}}
        <div class="mb-4">
            <label class="block">Alamat</label>
            <textarea name="address" class="w-full border rounded px-3 py-2">{{ old('address', $user->address) }}</textarea>
        </div>

        {{-- City --}}
        <div class="mb-4">
            <label class="block">Kota</label>
            <input type="text" name="city" value="{{ old('city', $user->city) }}" class="w-full border rounded px-3 py-2">
        </div>

        {{-- Contact No --}}
        <div class="mb-4">
            <label class="block">No HP</label>
            <input type="text" name="contact_no" value="{{ old('contact_no', $user->contact_no) }}" class="w-full border rounded px-3 py-2">
        </div>

        {{-- Paypal ID --}}
        <div class="mb-4">
            <label class="block">Paypal ID</label>
            <input type="text" name="paypal_id" value="{{ old('paypal_id', $user->paypal_id) }}" class="w-full border rounded px-3 py-2">
        </div>

        {{-- Password --}}
        <div class="mb-4">
            <label class="block">Password Baru</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2">
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full border rounded px-3 py-2 mt-2">
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>
@endsection

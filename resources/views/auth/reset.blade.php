@extends('shop.layout')
@section('title', 'Reset Password')
@section('content')
<div class="max-w-md mx-auto bg-white border rounded-xl p-6">
    <h1 class="text-xl font-bold mb-4">Buat Password Baru</h1>
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="email" name="email" value="{{ old('email', $email) }}" class="w-full border rounded-lg px-3 py-2" required>
        <input type="password" name="password" placeholder="Password baru (min. 6 karakter)" class="w-full border rounded-lg px-3 py-2" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi password" class="w-full border rounded-lg px-3 py-2" required>
        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg">Simpan Password</button>
    </form>
</div>
@endsection

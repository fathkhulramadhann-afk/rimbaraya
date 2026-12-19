@extends('shop.layout')
@section('title', 'Daftar')
@section('content')
<div class="max-w-md mx-auto bg-white border rounded-xl p-6">
    <h1 class="text-xl font-bold mb-4">Daftar Akun</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div><label class="text-sm font-medium">Nama</label>
            <input name="name" value="{{ old('name') }}" class="w-full border rounded-lg px-3 py-2 mt-1" required autofocus></div>
        <div><label class="text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg px-3 py-2 mt-1" required></div>
        <div><label class="text-sm font-medium">Password (min. 6 karakter)</label>
            <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 mt-1" required></div>
        <div><label class="text-sm font-medium">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2 mt-1" required></div>
        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg">Daftar</button>
    </form>
    <p class="text-sm text-gray-500 mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600">Masuk</a></p>
</div>
@endsection

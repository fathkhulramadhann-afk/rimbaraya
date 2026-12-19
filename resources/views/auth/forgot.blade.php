@extends('shop.layout')
@section('title', 'Lupa Password')
@section('content')
<div class="max-w-md mx-auto bg-white border rounded-xl p-6">
    <h1 class="text-xl font-bold mb-2">Lupa Password</h1>
    <p class="text-sm text-gray-500 mb-4">Masukkan email Anda, kami kirim link untuk membuat password baru.</p>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded-lg px-3 py-2" required autofocus>
        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg">Kirim Link Reset</button>
    </form>
    <p class="text-sm mt-4"><a href="{{ route('login') }}" class="text-indigo-600">Kembali ke halaman masuk</a></p>
</div>
@endsection

@extends('shop.layout')
@section('title', 'Masuk')
@section('content')
<div class="max-w-md mx-auto bg-white border rounded-xl p-6">
    <h1 class="text-xl font-bold mb-4">Masuk</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div><label class="text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg px-3 py-2 mt-1" required autofocus></div>
        <div><label class="text-sm font-medium">Password</label>
            <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 mt-1" required></div>
        <div class="flex justify-between text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="text-indigo-600">Lupa password?</a>
        </div>
        <button class="w-full bg-indigo-600 text-white py-2 rounded-lg">Masuk</button>
    </form>
    <p class="text-sm text-gray-500 mt-4">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600">Daftar</a></p>
</div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - RIMBA RAYA</title>
    {{-- Tailwind CSS via CDN (tidak perlu npm / Vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { font-size: 17px; }
        /* Lebar konten: ubah 1700px untuk lebih lebar / lebih sempit */
        .wrap { max-width: 1700px; margin-left: auto; margin-right: auto; padding-left: 2rem; padding-right: 2rem; }
    </style>
    <script>
        // Warna aksen toko = hijau. Untuk merah ganti 600 menjadi '#dc2626'
        tailwind.config = { theme: { extend: { colors: { indigo: { 50:'#f0fdf4', 100:'#dcfce7', 600:'#15803d', 700:'#166534' } } } } }
    </script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">
@php
    $cartCount = collect(session('cart', []))->sum();
    $navCategories = \App\Models\Category::orderBy('name')->get();
@endphp

{{-- Bar paling atas --}}
<div class="bg-gray-900 text-gray-300 text-xs py-2">
    <div class="wrap flex justify-between gap-4">
        <span>🚚 Pengiriman ke seluruh Indonesia · Barang original</span>
        <span>🎟️ Pakai voucher <b class="text-green-400">RIMBA10</b> diskon 10%</span>
    </div>
</div>

{{-- Logo + pencarian + masuk/daftar + keranjang --}}
<header class="bg-white py-5">
    <div class="wrap flex items-center gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <span class="text-5xl">🌲</span>
            <span>
                <span class="block text-3xl font-extrabold tracking-wide text-indigo-600 leading-none">RIMBA RAYA</span>
                <span class="block text-xs tracking-widest text-gray-500 uppercase mt-1.5">Outdoor &amp; Nutrisi Olahraga</span>
            </span>
        </a>

        <form action="{{ route('home') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl mx-auto">
            <input name="q" value="{{ request('q') }}" placeholder="Cari tenda, carrier, protein bar..."
                   class="flex-1 min-w-0 border rounded-l px-4 py-2.5">
            <button class="bg-indigo-600 text-white px-6 rounded-r font-semibold hover:bg-indigo-700">Cari</button>
        </form>

        <div class="flex items-center gap-3 shrink-0 ml-auto md:ml-0">
            @auth
                <span class="hidden xl:block text-sm text-gray-600">Halo, <b>{{ auth()->user()->name }}</b></span>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 rounded bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700">Admin</a>
                @endif
                <a href="{{ route('orders.index') }}" class="px-4 py-2.5 rounded border border-indigo-600 text-indigo-600 font-semibold text-sm hover:bg-indigo-50">Pesanan</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2.5 rounded border font-semibold text-sm text-gray-600 hover:border-red-500 hover:text-red-500">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded border border-indigo-600 text-indigo-600 font-semibold hover:bg-indigo-50">Masuk</a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Daftar</a>
            @endauth

            <a href="{{ route('cart.index') }}" class="flex items-center gap-3 border rounded px-4 py-2.5 hover:border-indigo-600">
                <span class="font-semibold">🛒 Keranjang</span>
                <span class="bg-indigo-600 text-white text-sm font-bold w-7 h-7 rounded flex items-center justify-center">{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>

{{-- Menu kategori --}}
<nav class="bg-white border-y shadow-sm">
    <div class="wrap flex overflow-x-auto text-sm font-bold uppercase">
        <a href="{{ route('home') }}"
           class="px-5 py-4 whitespace-nowrap {{ request()->routeIs('home') && !request('category') ? 'bg-indigo-600 text-white' : 'hover:text-indigo-600' }}">Beranda</a>
        @foreach($navCategories as $c)
            <a href="{{ route('home', ['category' => $c->slug]) }}"
               class="px-5 py-4 whitespace-nowrap {{ request('category') === $c->slug ? 'bg-indigo-600 text-white' : 'hover:text-indigo-600' }}">{{ $c->name }}</a>
        @endforeach
    </div>
</nav>

<main class="wrap w-full py-8 flex-1">
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
            <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-gray-900 text-gray-400 text-sm text-center py-10">
    <p class="font-bold text-white tracking-wide">🌲 RIMBA RAYA</p>
    <p class="mt-1">Perlengkapan outdoor, minuman energi, dan makanan protein untuk olahraga.</p>
    <p class="mt-3 text-xs">&copy; {{ date('Y') }} RIMBA RAYA. Semua hak dilindungi.</p>
</footer>
</body>
</html>
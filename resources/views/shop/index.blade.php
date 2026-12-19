@extends('shop.layout')
@section('title', 'Beranda')
@section('content')

{{-- Strip keunggulan --}}
@unless($filtering)
<div class="grid md:grid-cols-3 gap-6 mb-10">
    @foreach([['✅','Produk original','Peralatan dan nutrisi pilihan dari merek terpercaya.'],
              ['🎟️','Voucher diskon','Pakai kode RIMBA10 untuk potongan 10% saat checkout.'],
              ['💳','Pembayaran mudah','Transfer bank atau bayar di tempat (COD).']] as [$ic, $t, $d])
        <div class="flex items-start gap-3">
            <span class="w-12 h-12 shrink-0 rounded-full border flex items-center justify-center bg-white">{{ $ic }}</span>
            <div><p class="font-semibold">{{ $t }}</p><p class="text-sm text-gray-500">{{ $d }}</p></div>
        </div>
    @endforeach
</div>
@endunless

<div class="grid md:grid-cols-[280px_1fr] gap-8">
    {{-- ===== Sidebar ===== --}}
    <aside class="md:col-span-1 space-y-8">
        <div class="bg-white border rounded overflow-hidden">
            <h2 class="bg-indigo-600 text-white font-semibold px-4 py-3">Kategori</h2>
            <ul>
                @foreach($categories as $c)
                    <li class="border-b last:border-0">
                        <a href="{{ route('home', ['category' => $c->slug]) }}"
                           class="flex justify-between px-4 py-3 hover:bg-gray-50 {{ request('category') === $c->slug ? 'text-indigo-600 font-semibold' : '' }}">
                            <span>{{ $c->name }} ({{ $c->products_count }})</span><span class="text-gray-400">›</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white border rounded">
            <h2 class="px-4 py-3 border-b border-b-green-600 font-semibold uppercase text-sm">Terbaru</h2>
            @foreach($latest as $p)
                <a href="{{ route('products.show', $p) }}" class="flex gap-3 p-3 border-b last:border-0 hover:bg-gray-50">
                    <img src="{{ $p->image_url }}" alt="" class="w-14 h-14 rounded object-cover">
                    <span class="text-sm">
                        <span class="block text-xs uppercase text-gray-400">{{ $p->category->name }}</span>
                        <span class="block font-medium leading-snug">{{ $p->name }}</span>
                        <span class="block text-indigo-600 font-bold">{{ $p->price_formatted }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </aside>

    {{-- ===== Konten utama ===== --}}
    <div class="min-w-0">
        @if($filtering)
            <h1 class="text-lg font-bold mb-4">
                @if(request('q')) Hasil pencarian “{{ request('q') }}”
                @else {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Produk' }} @endif
                <span class="text-sm font-normal text-gray-500">({{ $products->total() }} produk)</span>
            </h1>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-5">
                @forelse($products as $p) @include('shop.card', ['p' => $p])
                @empty <p class="col-span-full text-center text-gray-500 py-12">Produk tidak ditemukan.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        @else
            {{-- Banner --}}
            <div class="rounded overflow-hidden mb-8 p-8 md:p-14 flex items-center justify-between gap-6"
                 style="background:linear-gradient(135deg,#14532d,#15803d 55%,#65a30d)">
                <div class="bg-white/95 rounded p-5 max-w-md">
                    <p class="text-xs font-bold tracking-widest text-gray-500">PERLENGKAPAN OUTDOOR</p>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-indigo-600 leading-tight">RIMBA RAYA</h1>
                    <p class="font-bold text-gray-800">Jelajahi Rimba, Penuhi Tenagamu.</p>
                    <p class="text-gray-600 mt-2">Tenda, carrier, minuman energi, dan makanan protein untuk setiap pendakian dan latihanmu.</p>
                    <a href="{{ route('home', ['category' => 'minuman-energi']) }}" class="inline-block mt-4 bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded">Belanja Sekarang</a>
                </div>
                <div class="hidden md:block text-8xl leading-none select-none">⛺<br>🎒</div>
            </div>

            @if($sections->isEmpty())
                <div class="bg-white border rounded p-10 text-center text-gray-500">
                    <p class="text-lg font-semibold text-gray-700">Belum ada produk</p>
                    <p class="text-sm mt-1">Silakan kembali lagi nanti.</p>
                </div>
            @endif

            {{-- Produk per kategori --}}
            @foreach($sections as $section)
                <div class="mb-10">
                    <div class="flex items-center justify-between border-b mb-5">
                        <h2 class="border border-green-600 border-b-0 text-indigo-600 font-bold px-4 py-2 bg-white">{{ $section->name }}</h2>
                        <a href="{{ route('home', ['category' => $section->slug]) }}" class="text-sm text-gray-500 hover:text-indigo-600">Lihat semua ›</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-5">
                        @foreach($section->products as $p) @include('shop.card', ['p' => $p]) @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
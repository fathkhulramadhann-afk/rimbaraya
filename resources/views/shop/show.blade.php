@extends('shop.layout')
@section('title', $product->name)
@section('content')
<div class="bg-white rounded-xl border p-6 grid md:grid-cols-2 gap-8">
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full rounded-lg">
    <div>
        <p class="text-sm text-gray-400">{{ $product->category->name }}</p>
        <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>
        <p class="text-2xl text-indigo-600 font-semibold mt-3">{{ $product->price_formatted }}</p>
        <p class="text-sm mt-2 {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ $product->stock > 0 ? "Stok tersedia: {$product->stock}" : 'Stok habis' }}
        </p>
        <p class="mt-4 text-gray-600 whitespace-pre-line">{{ $product->description }}</p>

        @if($product->stock > 0)
        <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-6 flex gap-3">
            @csrf
            <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="w-20 border rounded-lg px-3 py-2">
            <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Tambah ke Keranjang</button>
        </form>
        @endif
    </div>
</div>
@endsection

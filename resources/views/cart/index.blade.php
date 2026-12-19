@extends('shop.layout')
@section('title', 'Keranjang')
@section('content')
<h1 class="text-2xl font-bold mb-4">Keranjang Belanja</h1>
@if($items->isEmpty())
    <p class="text-gray-500">Keranjang kosong. <a href="{{ route('home') }}" class="text-indigo-600">Mulai belanja</a></p>
@else
<div class="bg-white rounded-xl border divide-y">
    @foreach($items as $i)
    <div class="p-4 flex items-center gap-4">
        <img src="{{ $i['product']->image_url }}" class="w-16 h-16 rounded object-cover">
        <div class="flex-1">
            <a href="{{ route('products.show', $i['product']) }}" class="font-medium">{{ $i['product']->name }}</a>
            <p class="text-sm text-gray-500">{{ $i['product']->price_formatted }}</p>
        </div>
        <form method="POST" action="{{ route('cart.update', $i['product']) }}" class="flex gap-2">
            @csrf @method('PATCH')
            <input type="number" name="qty" value="{{ $i['qty'] }}" min="0" max="{{ $i['product']->stock }}" class="w-16 border rounded px-2 py-1">
            <button class="text-sm text-indigo-600">Ubah</button>
        </form>
        <p class="w-32 text-right font-semibold">Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</p>
        <form method="POST" action="{{ route('cart.remove', $i['product']) }}">
            @csrf @method('DELETE')
            <button class="text-red-500 text-sm">Hapus</button>
        </form>
    </div>
    @endforeach
</div>
<div class="mt-4 flex justify-between items-center">
    <p class="text-lg">Total: <strong class="text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
    <a href="{{ route('checkout.create') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg">Checkout</a>
</div>
@endif
@endsection

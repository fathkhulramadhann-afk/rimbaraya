@extends('shop.layout')
@section('title', 'Checkout')
@section('content')
<h1 class="text-2xl font-bold mb-4">Checkout</h1>
<div class="grid md:grid-cols-3 gap-6">
    <form method="POST" action="{{ route('checkout.store') }}" class="md:col-span-2 bg-white rounded-xl border p-6 space-y-4">
        @csrf
        <div>
            <label class="text-sm font-medium">Nama Penerima</label>
            <input name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="text-sm font-medium">No. Telepon / WhatsApp</label>
            <input name="phone" value="{{ old('phone') }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="text-sm font-medium">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="w-full border rounded-lg px-3 py-2 mt-1" required>{{ old('address') }}</textarea>
        </div>
        <div>
            <label class="text-sm font-medium">Catatan (opsional)</label>
            <textarea name="note" rows="2" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('note') }}</textarea>
        </div>
        <div>
            <label class="text-sm font-medium">Kode Voucher (opsional)</label>
            <input name="voucher" value="{{ old('voucher') }}" placeholder="contoh: RIMBA10" class="w-full border rounded-lg px-3 py-2 mt-1 uppercase">
        </div>
        <div>
            <label class="text-sm font-medium">Metode Pembayaran</label>
            <select name="payment_method" class="w-full border rounded-lg px-3 py-2 mt-1">
                <option value="transfer">Transfer Bank</option>
                <option value="cod">Bayar di Tempat (COD)</option>
            </select>
        </div>
        <button class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg">Buat Pesanan</button>
    </form>

    <div class="bg-white rounded-xl border p-6 h-fit">
        <h2 class="font-semibold mb-3">Ringkasan</h2>
        @foreach($items as $i)
            <div class="flex justify-between text-sm py-1">
                <span>{{ $i['product']->name }} × {{ $i['qty'] }}</span>
                <span>Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</span>
            </div>
        @endforeach
        <hr class="my-3">
        <div class="flex justify-between font-semibold">
            <span>Total</span><span class="text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection

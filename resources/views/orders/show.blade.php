@extends('shop.layout')
@section('title', $order->code)
@section('content')
<div class="bg-white rounded-xl border p-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-xl font-bold">{{ $order->code }}</h1>
            <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-sm">{{ $order->status_label }}</span>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mt-6 text-sm">
        <div>
            <p class="font-semibold mb-1">Pengiriman</p>
            <p>{{ $order->name }} ({{ $order->phone }})</p>
            <p class="text-gray-600 whitespace-pre-line">{{ $order->address }}</p>
        </div>
        <div>
            <p class="font-semibold mb-1">Pembayaran</p>
            <p>{{ $order->payment_method === 'cod' ? 'Bayar di Tempat (COD)' : 'Transfer Bank' }}</p>
            @if($order->status === 'pending' && $order->payment_method === 'transfer')
                <p class="mt-2 p-3 bg-yellow-50 rounded-lg text-yellow-800">
                    Silakan transfer ke <strong>BCA 1234567890 a.n. RIMBA RAYA</strong> dan konfirmasi ke admin.
                </p>
            @endif
        </div>
    </div>

    <table class="w-full mt-6 text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Produk</th><th>Harga</th><th>Qty</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $i)
            <tr class="border-b">
                <td class="py-2">{{ $i->name }}</td>
                <td>Rp {{ number_format($i->price, 0, ',', '.') }}</td>
                <td>{{ $i->qty }}</td>
                <td class="text-right">Rp {{ number_format($i->price * $i->qty, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @if($order->discount > 0)
        <p class="text-right mt-4 text-sm text-gray-500">Voucher {{ $order->voucher_code }}: -Rp {{ number_format($order->discount, 0, ',', '.') }}</p>
    @endif
    <p class="text-right mt-1 text-lg">Total: <strong class="text-indigo-600">Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
</div>
@endsection

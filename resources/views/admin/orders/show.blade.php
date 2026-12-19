@extends('shop.layout')
@section('title', $order->code)
@section('content')
@include('admin.nav')
<div class="bg-white border rounded-xl p-6">
    <div class="flex justify-between items-start flex-wrap gap-4">
        <div>
            <h1 class="text-xl font-bold">{{ $order->code }}</h1>
            <p class="text-sm text-gray-500">{{ $order->user->name }} · {{ $order->created_at->format('d M Y H:i') }}</p>
        </div>
        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex gap-2">
            @csrf @method('PATCH')
            <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                @foreach(\App\Models\Order::STATUSES as $k => $label)
                    <option value="{{ $k }}" @selected($order->status === $k)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="bg-indigo-600 text-white px-4 rounded-lg text-sm">Update</button>
        </form>
    </div>

    <div class="mt-6 text-sm">
        <p class="font-semibold">Pengiriman</p>
        <p>{{ $order->name }} ({{ $order->phone }})</p>
        <p class="whitespace-pre-line text-gray-600">{{ $order->address }}</p>
        @if($order->note)<p class="mt-2 text-gray-500">Catatan: {{ $order->note }}</p>@endif
        <p class="mt-2">Pembayaran: {{ $order->payment_method === 'cod' ? 'COD' : 'Transfer Bank' }}</p>
    </div>

    <table class="w-full mt-6 text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Produk</th><th>Harga</th><th>Qty</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $i)
            <tr class="border-b"><td class="py-2">{{ $i->name }}</td><td>Rp {{ number_format($i->price,0,',','.') }}</td><td>{{ $i->qty }}</td><td class="text-right">Rp {{ number_format($i->price*$i->qty,0,',','.') }}</td></tr>
        @endforeach
        </tbody>
    </table>
    @if($order->discount > 0)
        <p class="text-right mt-4 text-sm text-gray-500">Voucher {{ $order->voucher_code }}: -Rp {{ number_format($order->discount, 0, ',', '.') }}</p>
    @endif
    <p class="text-right mt-1 text-lg">Total: <strong class="text-indigo-600">Rp {{ number_format($order->total,0,',','.') }}</strong></p>
</div>
@endsection

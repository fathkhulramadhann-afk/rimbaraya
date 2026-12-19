@extends('shop.layout')
@section('title', 'Admin')
@section('content')
@include('admin.nav')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([['Produk', $productCount], ['Pesanan', $orderCount], ['Pelanggan', $customerCount], ['Pendapatan', 'Rp '.number_format($revenue,0,',','.')]] as [$l, $v])
        <div class="bg-white border rounded-xl p-4">
            <p class="text-sm text-gray-500">{{ $l }}</p>
            <p class="text-2xl font-bold mt-1">{{ $v }}</p>
        </div>
    @endforeach
</div>

<h2 class="font-semibold mt-8 mb-3">Pesanan Terbaru</h2>
<div class="bg-white border rounded-xl divide-y">
    @forelse($latestOrders as $o)
        <a href="{{ route('admin.orders.show', $o) }}" class="p-4 flex justify-between hover:bg-gray-50 text-sm">
            <span>{{ $o->code }} — {{ $o->user->name }}</span>
            <span>Rp {{ number_format($o->total, 0, ',', '.') }} · {{ $o->status_label }}</span>
        </a>
    @empty
        <p class="p-4 text-gray-500 text-sm">Belum ada pesanan.</p>
    @endforelse
</div>
@endsection

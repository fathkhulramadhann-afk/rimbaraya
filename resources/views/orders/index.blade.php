@extends('shop.layout')
@section('title', 'Pesanan Saya')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pesanan Saya</h1>
<div class="bg-white rounded-xl border divide-y">
    @forelse($orders as $o)
        <a href="{{ route('orders.show', $o) }}" class="p-4 flex justify-between hover:bg-gray-50">
            <div>
                <p class="font-medium">{{ $o->code }}</p>
                <p class="text-sm text-gray-500">{{ $o->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="font-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</p>
                <p class="text-sm text-indigo-600">{{ $o->status_label }}</p>
            </div>
        </a>
    @empty
        <p class="p-6 text-gray-500">Belum ada pesanan.</p>
    @endforelse
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection

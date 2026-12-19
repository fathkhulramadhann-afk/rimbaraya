@extends('shop.layout')
@section('title', 'Kelola Pesanan')
@section('content')
@include('admin.nav')
<div class="flex justify-between flex-wrap gap-3 mb-4">
    @include('admin.search', ['ph' => 'Cari kode / nama penerima...'])
    <div class="flex gap-2 text-sm flex-wrap">
        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1 border rounded-full bg-white">Semua</a>
        @foreach(\App\Models\Order::STATUSES as $k => $label)
            <a href="{{ route('admin.orders.index', ['status' => $k]) }}" class="px-3 py-1 border rounded-full {{ request('status') === $k ? 'bg-indigo-600 text-white' : 'bg-white' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-gray-500 border-b"><th class="p-3">Kode</th><th>Penerima</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="border-b">
            <td class="p-3 font-medium">{{ $o->code }}</td><td>{{ $o->name }}</td><td>{{ $o->created_at->format('d M Y H:i') }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td><td>{{ $o->status_label }}</td>
            <td class="text-right pr-3 whitespace-nowrap">
                <a href="{{ route('admin.orders.show', $o) }}" class="text-indigo-600">Detail</a>
                <form method="POST" action="{{ route('admin.orders.destroy', $o) }}" class="inline" onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection

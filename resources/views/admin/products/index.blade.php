@extends('shop.layout')
@section('title', 'Kelola Produk')
@section('content')
@include('admin.nav')

{{-- Notifikasi sukses setelah tambah, edit, atau hapus produk --}}
@if (session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="flex justify-between flex-wrap gap-3 mb-4">
    @include('admin.search', ['ph' => 'Cari produk...'])
    <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Produk</a>
</div>

<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-gray-500 border-b"><th class="p-3">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr class="border-b">
            <td class="p-3 flex items-center gap-3">
                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-10 h-10 rounded object-cover">
                <span>{{ $p->name }}</span>
            </td>
            <td>{{ $p->category->name ?? '-' }}</td>
            <td>{{ $p->price_formatted }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="text-right pr-3 whitespace-nowrap">
                <a href="{{ route('admin.products.edit', $p) }}" class="text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 ml-2">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection

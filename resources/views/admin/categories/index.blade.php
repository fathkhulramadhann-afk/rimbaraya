@extends('shop.layout')
@section('title', 'Kategori')
@section('content')
@include('admin.nav')
<div class="flex justify-between flex-wrap gap-3 mb-4">
    @include('admin.search', ['ph' => 'Cari kategori...'])
    <a href="{{ route('admin.categories.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Kategori</a>
</div>
<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-gray-500 border-b"><th class="p-3">#</th><th>Nama</th><th>Slug</th><th>Jumlah Produk</th><th></th></tr></thead>
    <tbody>
    @forelse($categories as $c)
        <tr class="border-b">
            <td class="p-3">{{ $categories->firstItem() + $loop->index }}</td>
            <td>{{ $c->name }}</td><td class="text-gray-500">{{ $c->slug }}</td><td>{{ $c->products_count }}</td>
            <td class="text-right pr-3 whitespace-nowrap">
                <a href="{{ route('admin.categories.edit', $c) }}" class="text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="p-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection

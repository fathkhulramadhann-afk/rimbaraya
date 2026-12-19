@extends('shop.layout')
@section('title', 'Pelanggan')
@section('content')
@include('admin.nav')
<div class="flex justify-between flex-wrap gap-3 mb-4">
    @include('admin.search', ['ph' => 'Cari nama / email...'])
    <a href="{{ route('admin.customers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Pelanggan</a>
</div>
<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-gray-500 border-b"><th class="p-3">Nama</th><th>Email</th><th>Pesanan</th><th>Terdaftar</th><th></th></tr></thead>
    <tbody>
    @forelse($customers as $c)
        <tr class="border-b">
            <td class="p-3">{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->orders_count }}</td><td>{{ $c->created_at->format('d M Y') }}</td>
            <td class="text-right pr-3 whitespace-nowrap">
                <a href="{{ route('admin.customers.edit', $c) }}" class="text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.customers.destroy', $c) }}" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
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
<div class="mt-4">{{ $customers->links() }}</div>
@endsection

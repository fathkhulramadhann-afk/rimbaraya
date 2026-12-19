@extends('shop.layout')
@section('title', 'Voucher')
@section('content')
@include('admin.nav')
<div class="flex justify-between flex-wrap gap-3 mb-4">
    @include('admin.search', ['ph' => 'Cari kode voucher...'])
    <a href="{{ route('admin.vouchers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">+ Tambah Voucher</a>
</div>
<div class="bg-white border rounded-xl overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-gray-500 border-b"><th class="p-3">Kode</th><th>Potongan</th><th>Min. Belanja</th><th>Terpakai</th><th>Kedaluwarsa</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($vouchers as $v)
        <tr class="border-b">
            <td class="p-3 font-mono font-semibold">{{ $v->code }}</td>
            <td>{{ $v->label }}</td>
            <td>Rp {{ number_format($v->min_purchase, 0, ',', '.') }}</td>
            <td>{{ $v->used }} / {{ $v->quota }}</td>
            <td>{{ $v->expires_at?->format('d M Y') ?? '-' }}</td>
            <td>{{ $v->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="text-right pr-3 whitespace-nowrap">
                <a href="{{ route('admin.vouchers.edit', $v) }}" class="text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('admin.vouchers.destroy', $v) }}" class="inline" onsubmit="return confirm('Hapus voucher ini?')">
                    @csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="p-6 text-center text-gray-500">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $vouchers->links() }}</div>
@endsection

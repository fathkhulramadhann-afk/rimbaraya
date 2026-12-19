@extends('shop.layout')
@section('title', $voucher->exists ? 'Edit Voucher' : 'Tambah Voucher')
@section('content')
@include('admin.nav')
<form method="POST" action="{{ $voucher->exists ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}"
      class="bg-white border rounded-xl p-6 max-w-lg space-y-4">
    @csrf
    @if($voucher->exists) @method('PUT') @endif
    <div>
        <label class="text-sm font-medium">Kode Voucher</label>
        <input name="code" value="{{ old('code', $voucher->code) }}" class="w-full border rounded-lg px-3 py-2 mt-1 uppercase" required>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Jenis Potongan</label>
            <select name="type" class="w-full border rounded-lg px-3 py-2 mt-1">
                <option value="percent" @selected(old('type', $voucher->type) === 'percent')>Persen (%)</option>
                <option value="fixed" @selected(old('type', $voucher->type) === 'fixed')>Nominal (Rp)</option>
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Nilai</label>
            <input type="number" name="value" min="1" value="{{ old('value', $voucher->value) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Minimal Belanja (Rp)</label>
            <input type="number" name="min_purchase" min="0" value="{{ old('min_purchase', $voucher->min_purchase) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="text-sm font-medium">Kuota</label>
            <input type="number" name="quota" min="1" value="{{ old('quota', $voucher->quota) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
    </div>
    <div>
        <label class="text-sm font-medium">Tanggal Kedaluwarsa (opsional)</label>
        <input type="date" name="expires_at" value="{{ old('expires_at', $voucher->expires_at?->format('Y-m-d')) }}" class="w-full border rounded-lg px-3 py-2 mt-1">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->is_active))> Voucher aktif
    </label>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('admin.vouchers.index') }}" class="px-6 py-2 border rounded-lg">Batal</a>
    </div>
</form>
@endsection

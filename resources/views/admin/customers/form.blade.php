@extends('shop.layout')
@section('title', $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('content')
@include('admin.nav')
<form method="POST" action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}"
      class="bg-white border rounded-xl p-6 max-w-md space-y-4">
    @csrf
    @if($customer->exists) @method('PUT') @endif
    <div>
        <label class="text-sm font-medium">Nama</label>
        <input name="name" value="{{ old('name', $customer->name) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
    </div>
    <div>
        <label class="text-sm font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
    </div>
    <div>
        <label class="text-sm font-medium">Password {{ $customer->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 mt-1" {{ $customer->exists ? '' : 'required' }}>
    </div>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('admin.customers.index') }}" class="px-6 py-2 border rounded-lg">Batal</a>
    </div>
</form>
@endsection

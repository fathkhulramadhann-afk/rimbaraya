@extends('shop.layout')
@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
@include('admin.nav')
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      class="bg-white border rounded-xl p-6 max-w-md space-y-4">
    @csrf
    @if($category->exists) @method('PUT') @endif
    <div>
        <label class="text-sm font-medium">Nama Kategori</label>
        <input name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
    @error('name')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror
</div>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 border rounded-lg">Batal</a>
    </div>
</form>
@endsection

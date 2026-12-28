@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('content')
@include('partials.menu')

{{-- Form tambah/edit produk dengan enctype multipart agar unggah & ganti foto berjalan --}}
<form method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      class="bg-white border rounded-xl p-6 max-w-2xl space-y-4">
    @csrf
    @if ($product->exists)
        @method('PUT')
    @endif

    <x-field name="name" label="Nama Produk" :value="$product->name" required />

    <div>
        <label for="category_id" class="text-sm font-medium">Kategori</label>
        <select id="category_id" name="category_id" class="w-full border rounded-lg px-3 py-2 mt-1" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <x-field name="price" label="Harga (Rp)" type="number" :value="$product->price" min="0" required />
        <x-field name="stock" label="Stok" type="number" :value="$product->stock ?? 0" min="0" required />
    </div>

    <div>
        <label for="description" class="text-sm font-medium">Deskripsi</label>
        <textarea id="description" name="description" rows="4" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="text-sm font-medium">Gambar (JPG, PNG, WEBP — maks. 2 MB)</label>
        @if ($product->image)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-24 rounded my-2">
        @endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="block mt-1 text-sm">
        @error('image')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Produk aktif
    </label>

    <div class="flex gap-3">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border rounded-lg">Batal</a>
    </div>
</form>
@endsection

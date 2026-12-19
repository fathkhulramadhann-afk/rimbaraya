@extends('shop.layout')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('content')
@include('admin.nav')
<form method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
      class="bg-white border rounded-xl p-6 max-w-2xl space-y-4">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div>
        <label class="text-sm font-medium">Nama Produk</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
    </div>
    <div>
        <label class="text-sm font-medium">Kategori</label>
        <select name="category_id" class="w-full border rounded-lg px-3 py-2 mt-1" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="text-sm font-medium">Harga (Rp)</label>
            <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="text-sm font-medium">Stok</label>
            <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full border rounded-lg px-3 py-2 mt-1" required>
        </div>
    </div>
    <div>
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full border rounded-lg px-3 py-2 mt-1">{{ old('description', $product->description) }}</textarea>
    </div>
    <div>
        <label class="text-sm font-medium">Gambar</label>
        @if($product->image)<img src="{{ $product->image_url }}" class="w-24 rounded my-2">@endif
        <input type="file" name="image" accept="image/*" class="block mt-1 text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Tampilkan di toko
    </label>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border rounded-lg">Batal</a>
    </div>
</form>
@endsection

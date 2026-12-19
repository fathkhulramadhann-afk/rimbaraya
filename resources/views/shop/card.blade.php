<div class="bg-white border rounded overflow-hidden flex flex-col hover:shadow-md transition">
    <a href="{{ route('products.show', $p) }}" class="block bg-gray-50">
        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full aspect-square object-cover">
    </a>
    <div class="p-3 flex-1 flex flex-col">
        <p class="text-xs uppercase text-gray-400">{{ $p->category->name }}</p>
        <a href="{{ route('products.show', $p) }}" class="text-sm font-semibold leading-snug mt-1 hover:text-indigo-600">{{ $p->name }}</a>
        <p class="text-indigo-600 font-bold mt-1">{{ $p->price_formatted }}</p>
        @if($p->stock < 1)
            <p class="text-xs text-red-500">Stok habis</p>
        @elseif($p->stock <= 5)
            <p class="text-xs text-amber-600">Sisa {{ $p->stock }}</p>
        @endif
        <form method="POST" action="{{ route('cart.add', $p) }}" class="mt-auto pt-3">
            @csrf
            <button class="w-full border border-gray-300 text-xs font-semibold tracking-wide py-2 rounded hover:bg-indigo-600 hover:text-white hover:border-indigo-600 disabled:opacity-40 disabled:cursor-not-allowed"
                    {{ $p->stock < 1 ? 'disabled' : '' }}>TAMBAH KE KERANJANG</button>
        </form>
    </div>
</div>

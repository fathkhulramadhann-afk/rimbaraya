<div class="flex gap-4 text-sm mb-6 border-b pb-3 overflow-x-auto">
    @foreach([
        'admin.dashboard' => ['Dashboard', 'admin.dashboard'],
        'admin.categories.index' => ['Kategori', 'admin.categories.*'],
        'admin.products.index' => ['Produk', 'admin.products.*'],
        'admin.vouchers.index' => ['Voucher', 'admin.vouchers.*'],
        'admin.customers.index' => ['Pelanggan', 'admin.customers.*'],
        'admin.orders.index' => ['Pesanan', 'admin.orders.*'],
    ] as $route => [$label, $pattern])
        <a href="{{ route($route) }}" class="whitespace-nowrap {{ request()->routeIs($pattern) ? 'font-semibold text-indigo-600' : '' }}">{{ $label }}</a>
    @endforeach
</div>

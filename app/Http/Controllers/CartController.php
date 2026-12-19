<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function cart(): array
    {
        return session('cart', []);
    }

    public function index()
    {
        $cart = $this->cart();
        $items = Product::whereIn('id', array_keys($cart))->get()->map(fn ($p) => [
            'product' => $p,
            'qty' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);

        return view('cart.index', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = $this->cart();
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $qty, $product->stock);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $qty = (int) $request->input('qty', 1);
        $cart = $this->cart();
        if ($qty < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, $product->stock);
        }
        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Product $product)
    {
        $cart = $this->cart();
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}

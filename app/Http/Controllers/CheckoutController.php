<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $items = Product::whereIn('id', array_keys($cart))->get()->map(fn ($p) => [
            'product' => $p,
            'qty' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);

        return view('checkout.create', ['items' => $items, 'total' => $items->sum('subtotal')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'note' => 'nullable|string',
            'payment_method' => 'required|in:transfer,cod',
            'voucher' => 'nullable|string|max:30',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($data, $cart, $request) {
            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get();
            $subtotal = 0;

            foreach ($products as $p) {
                if ($p->stock < $cart[$p->id]) {
                    throw ValidationException::withMessages(['cart' => "Stok {$p->name} tidak mencukupi."]);
                }
                $subtotal += $p->price * $cart[$p->id];
            }

            $discount = 0;
            $voucher = null;
            if (!empty($data['voucher'])) {
                $voucher = Voucher::where('code', strtoupper(trim($data['voucher'])))->lockForUpdate()->first();
                if (!$voucher) {
                    throw ValidationException::withMessages(['voucher' => 'Kode voucher tidak ditemukan.']);
                }
                if ($msg = $voucher->check($subtotal)) {
                    throw ValidationException::withMessages(['voucher' => $msg]);
                }
                $discount = $voucher->discountFor($subtotal);
                $voucher->increment('used');
            }

            $order = Order::create(Arr::except($data, ['voucher']) + [
                'user_id' => $request->user()->id,
                'code' => 'INV-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'voucher_code' => $voucher?->code,
                'discount' => $discount,
                'total' => $subtotal - $discount,
                'status' => 'pending',
            ]);

            foreach ($products as $p) {
                $order->items()->create([
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price,
                    'qty' => $cart[$p->id],
                ]);
                $p->decrement('stock', $cart[$p->id]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat. Terima kasih!');
    }
}

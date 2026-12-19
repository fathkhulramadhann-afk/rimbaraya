<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($x) => $x->where('code', 'like', "%{$s}%")->orWhere('name', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))]);

        DB::transaction(function () use ($order, $data) {
            if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
                $this->restore($order);
            }
            $order->update($data);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            if ($order->status === 'pending') {
                $this->restore($order);
            }
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan dihapus.');
    }

    /** Kembalikan stok produk dan kuota voucher. */
    private function restore(Order $order): void
    {
        foreach ($order->items as $item) {
            $item->product?->increment('stock', $item->qty);
        }
        if ($order->voucher_code) {
            Voucher::where('code', $order->voucher_code)->where('used', '>', 0)->decrement('used');
        }
    }
}

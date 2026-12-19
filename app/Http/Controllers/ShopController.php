<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $filtering = $request->filled('q') || $request->filled('category');

        $categories = Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')->get();

        $data = [
            'categories' => $categories,
            'filtering' => $filtering,
            'latest' => Product::with('category')->where('is_active', true)->orderByDesc('id')->take(4)->get(),
        ];

        if ($filtering) {
            $data['products'] = Product::with('category')
                ->where('is_active', true)
                ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
                ->when($request->category, fn ($q, $c) => $q->whereHas('category', fn ($x) => $x->where('slug', $c)))
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString();
        } else {
            // 4 produk terbaru untuk tiap kategori (seperti blok "Computer & Laptop" pada contoh)
            $data['sections'] = $categories->filter(fn ($c) => $c->products_count > 0)->map(function ($c) {
                $c->setRelation('products', $c->products()->with('category')
                    ->where('is_active', true)->orderByDesc('id')->take(5)->get());
                return $c;
            });
        }

        return view('shop.index', $data);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        return view('shop.show', compact('product'));
    }
}

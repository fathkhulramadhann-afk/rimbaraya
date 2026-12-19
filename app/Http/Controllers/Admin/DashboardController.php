<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'customerCount' => User::where('is_admin', false)->count(),
            'revenue' => Order::whereIn('status', ['paid', 'shipped', 'completed'])->sum('total'),
            'latestOrders' => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}

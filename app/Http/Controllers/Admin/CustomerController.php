<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('is_admin', false)->withCount('orders')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($x) => $x->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.form', ['customer' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
        User::create($data);

        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan ditambahkan.');
    }

    public function edit(User $customer)
    {
        abort_if($customer->is_admin, 404);
        return view('admin.customers.form', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        abort_if($customer->is_admin, 404);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($customer->id)],
            'password' => 'nullable|string|min:6',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $customer->update($data);

        return redirect()->route('admin.customers.index')->with('success', 'Pelanggan diperbarui.');
    }

    public function destroy(User $customer)
    {
        abort_if($customer->is_admin, 404);
        if ($customer->orders()->exists()) {
            return back()->with('error', 'Pelanggan memiliki riwayat pesanan, tidak dapat dihapus.');
        }
        $customer->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }
}

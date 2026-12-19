<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    private function rules(Request $request, ?Voucher $voucher = null): array
    {
        $valueRules = ['required', 'integer', 'min:1'];
        if ($request->type === 'percent') {
            $valueRules[] = 'max:100';
        }

        return [
            'code' => ['required', 'alpha_dash', 'max:30', Rule::unique('vouchers', 'code')->ignore($voucher?->id)],
            'type' => 'required|in:percent,fixed',
            'value' => $valueRules,
            'min_purchase' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1',
            'expires_at' => 'nullable|date',
        ];
    }

    public function index(Request $request)
    {
        $vouchers = Voucher::when($request->q, fn ($q, $s) => $q->where('code', 'like', "%{$s}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.form', ['voucher' => new Voucher(['type' => 'percent', 'quota' => 100, 'min_purchase' => 0, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');
        Voucher::create($data);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher ditambahkan.');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.form', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate($this->rules($request, $voucher));
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');
        $voucher->update($data);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();

        return back()->with('success', 'Voucher dihapus.');
    }
}

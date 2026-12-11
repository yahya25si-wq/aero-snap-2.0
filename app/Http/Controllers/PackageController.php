<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    /** Daftar paket + status keanggotaan pengguna. */
    public function index(Request $request)
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get();
        $current = $request->user()->activeSubscriptions()->with('plan')->get()->sortByDesc(fn ($s) => $s->plan?->rank())->first();

        return view('packages.index', compact('plans', 'current'));
    }

    /** Pilih metode pembayaran. */
    public function checkout(Plan $plan)
    {
        abort_unless($plan->is_active, 404);

        if ($plan->price <= 0) {
            return redirect()->route('photobooth')->with('success', __('pay.free_no_checkout'));
        }

        return view('packages.checkout', ['plan' => $plan, 'banks' => config('payment.demo.banks')]);
    }

    /** Buat transaksi. Nominal SELALU dihitung dari database, bukan dari input pengguna. */
    public function store(Request $request, Plan $plan)
    {
        abort_unless($plan->is_active && $plan->price > 0, 404);

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['qris', 'bank'])],
            'bank_code' => ['required_if:payment_method,bank', 'nullable', Rule::in(array_keys(config('payment.demo.banks')))],
        ]);

        $tx = Transaction::create([
            'invoice_number' => Transaction::newInvoiceNumber(),
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'payment_method' => $data['payment_method'] === 'qris' ? 'QRIS' : 'Transfer Bank',
            'bank_code' => $data['payment_method'] === 'bank' ? $data['bank_code'] : null,
            'is_demo' => config('payment.driver') === 'demo',
            'demo_status' => config('payment.driver') === 'demo' ? 'unpaid' : null,
            'status' => 'pending',
            'expires_at' => now()->addMinutes(config('payment.expire_minutes')),
        ]);

        return redirect()->route('payments.show', $tx);
    }
}

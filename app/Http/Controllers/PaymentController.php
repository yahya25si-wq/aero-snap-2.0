<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Payments\PaymentGateway;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function owned(Request $request, Transaction $transaction): Transaction
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        return $transaction;
    }

    /** Riwayat pembayaran milik pengguna. */
    public function index(Request $request)
    {
        $transactions = $request->user()->transactions()->with('plan')->latest()->paginate(10);

        return view('payments.index', compact('transactions'));
    }

    public function show(Request $request, Transaction $transaction, PaymentGateway $gateway, SubscriptionService $subscriptions)
    {
        $this->owned($request, $transaction);

        if ($transaction->isExpired()) {
            $transaction = $subscriptions->close($transaction, 'expired');
        }

        return view('payments.show', [
            'tx' => $transaction->load('plan'),
            'info' => $gateway->instructions($transaction),
            'demo' => $gateway->isDemo(),
        ]);
    }

    /** "Saya sudah bayar" → menunggu konfirmasi. */
    public function confirm(Request $request, Transaction $transaction)
    {
        $this->owned($request, $transaction);
        abort_unless($transaction->status === 'pending' && ! $transaction->isExpired(), 422);

        $transaction->update(['demo_status' => $transaction->is_demo ? 'waiting' : $transaction->demo_status]);

        return back()->with('success', __('pay.flash_waiting'));
    }

    /** Hanya untuk mode demo: simulasi hasil pembayaran untuk presentasi. */
    public function simulate(Request $request, Transaction $transaction, SubscriptionService $subscriptions)
    {
        $this->owned($request, $transaction);
        abort_unless($transaction->is_demo && config('payment.driver') === 'demo', 403);

        $result = $request->validate(['result' => ['required', 'in:success,failed,expired']])['result'];

        if ($result === 'success') {
            $subscriptions->activate($transaction);

            return back()->with('success', __('pay.flash_success_demo'));
        }
        $subscriptions->close($transaction, $result);

        return back()->with('error', __('pay.flash_'.$result));
    }
}

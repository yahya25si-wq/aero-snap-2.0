<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SubscriptionService;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Menampilkan seluruh transaksi.
     */
    public function index()
    {
        $transactions = Transaction::with([
            'user',
            'plan',
            'reviewer',
        ])
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Menyetujui pembayaran dan membuat subscription.
     */
    public function approve(Transaction $transaction, SubscriptionService $subscriptions)
    {
        $subscriptions->activate($transaction, auth()->id());

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Pembayaran berhasil disetujui dan langganan sudah dibuat!');
    }

    /**
     * Menolak pembayaran.
     */
    public function reject(Request $request, Transaction $transaction, SubscriptionService $subscriptions)
    {
        $validated = $request->validate([
            'admin_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $subscriptions->close($transaction, 'failed', auth()->id(), $validated['admin_note'] ?? null);

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil ditolak.');
    }
}

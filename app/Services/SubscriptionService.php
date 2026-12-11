<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Setujui transaksi pending dan buat langganan. Aman dari klik ganda (lock + cek status).
     * Dipakai oleh persetujuan admin dan simulasi demo.
     */
    public function activate(Transaction $transaction, ?int $reviewerId = null): Transaction
    {
        return DB::transaction(function () use ($transaction, $reviewerId) {
            $tx = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();

            if ($tx->status !== 'pending') {
                abort(422, __('pay.already_processed'));
            }
            $plan = $tx->plan ?? abort(422, __('pay.plan_missing'));

            $startsAt = now();
            // Perpanjangan: mulai setelah langganan berjangka yang masih aktif berakhir.
            $current = Subscription::where('user_id', $tx->user_id)->where('status', 'active')
                ->whereNotNull('ends_at')->where('ends_at', '>', $startsAt)->orderByDesc('ends_at')->first();
            if ($current) {
                $startsAt = $current->ends_at->copy();
            }

            Subscription::create([
                'user_id' => $tx->user_id, 'plan_id' => $tx->plan_id, 'transaction_id' => $tx->id,
                'starts_at' => $startsAt, 'ends_at' => $plan->duration_days ? $startsAt->copy()->addDays($plan->duration_days) : null,
                'status' => 'active',
            ]);

            $tx->update([
                'status' => 'paid', 'paid_at' => now(), 'reviewed_by' => $reviewerId, 'reviewed_at' => $reviewerId ? now() : null,
                'demo_status' => $tx->is_demo ? 'success' : $tx->demo_status,
            ]);

            return $tx;
        });
    }

    /** Tutup transaksi pending sebagai gagal / kedaluwarsa. */
    public function close(Transaction $transaction, string $outcome, ?int $reviewerId = null, ?string $note = null): Transaction
    {
        return DB::transaction(function () use ($transaction, $outcome, $reviewerId, $note) {
            $tx = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            if ($tx->status !== 'pending') {
                abort(422, __('pay.already_processed'));
            }
            $tx->update([
                'status' => 'rejected', 'demo_status' => $tx->is_demo ? $outcome : $tx->demo_status,
                'reviewed_by' => $reviewerId, 'reviewed_at' => $reviewerId ? now() : null, 'admin_note' => $note ?? $tx->admin_note,
            ]);

            return $tx;
        });
    }
}

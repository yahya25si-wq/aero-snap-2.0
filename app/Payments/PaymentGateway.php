<?php

namespace App\Payments;

use App\Models\Transaction;

/** Kontrak gateway pembayaran. Implementasi nyata (Midtrans/Xendit) cukup mengikuti kontrak ini. */
interface PaymentGateway
{
    /** Siapkan instruksi pembayaran untuk sebuah transaksi (nomor VA, QR, dll). */
    public function instructions(Transaction $transaction): array;

    /** Apakah gateway ini hanya simulasi? */
    public function isDemo(): bool;
}

<?php

namespace App\Payments;

use App\Models\Transaction;

/** Gateway simulasi: tidak terhubung ke rekening atau QRIS sungguhan. */
class DemoGateway implements PaymentGateway
{
    public function instructions(Transaction $transaction): array
    {
        $cfg = config('payment.demo');

        return [
            'merchant' => $cfg['merchant'],
            'account_name' => $cfg['account_name'],
            'account_number' => $cfg['account_number'],
            'bank' => $cfg['banks'][$transaction->bank_code] ?? null,
            // Isi QR jelas bertanda demo, tidak memuat rekening atau URL pembayaran.
            'qr_payload' => 'AEROSNAP-DEMO|'.$transaction->invoice_number.'|BUKAN-PEMBAYARAN-ASLI',
        ];
    }

    public function isDemo(): bool
    {
        return true;
    }
}

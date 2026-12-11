<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number', 'user_id', 'plan_id', 'amount', 'payment_method', 'is_demo', 'demo_status', 'bank_code',
        'expires_at', 'paid_at', 'payment_proof', 'status', 'reviewed_by', 'admin_note', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2', 'is_demo' => 'boolean',
            'reviewed_at' => 'datetime', 'expires_at' => 'datetime', 'paid_at' => 'datetime',
        ];
    }

    public static function newInvoiceNumber(): string
    {
        do {
            $n = 'AS'.now()->format('Ymd').strtoupper(Str::random(5));
        } while (static::where('invoice_number', $n)->exists());

        return $n;
    }

    /** Label status untuk pengguna (Belum Dibayar, Menunggu Konfirmasi, Berhasil (Simulasi), Gagal, Kedaluwarsa). */
    public function statusKey(): string
    {
        if ($this->demo_status) {
            return $this->demo_status;
        }

        return match ($this->status) { 'paid' => 'success', 'rejected' => 'failed', default => 'waiting' };
    }

    public function statusLabel(): string
    {
        return __('pay.status.'.$this->statusKey().($this->is_demo && $this->statusKey() === 'success' ? '_demo' : ''));
    }

    public function isExpired(): bool
    {
        return $this->status === 'pending' && $this->expires_at && $this->expires_at->isPast();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

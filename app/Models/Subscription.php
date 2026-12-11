<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'transaction_id',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    // Relasi ke pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke paket
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    // Relasi ke transaksi
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            // Pemilik langganan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Paket yang digunakan
            $table->foreignId('plan_id')
                ->constrained()
                ->restrictOnDelete();

            // Transaksi yang disetujui
            $table->foreignId('transaction_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            // Masa berlaku langganan
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();

            // Status langganan
            $table->enum('status', [
                'active',
                'expired',
                'cancelled',
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};

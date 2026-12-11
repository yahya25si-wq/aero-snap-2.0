<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('invoice_number', 32)->nullable()->unique()->after('id');
            $table->boolean('is_demo')->default(false)->after('payment_method');
            // unpaid | waiting | success | failed | expired  (kept apart from the legacy `status` enum)
            $table->string('demo_status', 20)->nullable()->after('is_demo');
            $table->string('bank_code', 20)->nullable()->after('demo_status');
            $table->timestamp('expires_at')->nullable()->after('bank_code');
            $table->timestamp('paid_at')->nullable()->after('expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn(['invoice_number', 'is_demo', 'demo_status', 'bank_code', 'expires_at', 'paid_at']);
        });
    }
};

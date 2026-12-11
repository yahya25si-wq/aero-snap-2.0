<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            // Entitlement level granted by the plan: free | basic | premium
            $table->string('tier', 20)->default('free')->after('name')->index();
            $table->string('description')->nullable()->after('tier');
            $table->boolean('is_popular')->default(false)->after('is_active');
            $table->unsignedSmallInteger('sort_order')->default(0)->after('is_popular');
        });

        // Backfill existing plans created before tiers existed (matches by name, case-insensitive).
        foreach (['basic' => 'pro', 'pro' => 'pro', 'premium' => 'premium'] as $name => $tier) {
            DB::table('plans')->whereRaw('LOWER(name) = ?', [$name])->update(['tier' => $tier]);
        }
        DB::table('plans')->whereRaw('LOWER(name) = ?', ['premium'])->update(['is_popular' => true]);

        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('role');
            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('avatar_path');
        });
        Schema::table('plans', function (Blueprint $table) {
            $table->dropIndex(['tier']);
            $table->dropColumn(['tier', 'description', 'is_popular', 'sort_order']);
        });
    }
};

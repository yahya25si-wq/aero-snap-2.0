<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Aero.Snap 2.0 final naming: Gratis / Pro / Premium. Safe to run on databases that already used "basic". */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['plans', 'frames', 'stickers', 'photo_filters', 'photo_layouts'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'tier')) {
                DB::table($table)->where('tier', 'basic')->update(['tier' => 'pro']);
            }
        }
        DB::table('plans')->whereRaw('LOWER(name) = ?', ['basic'])->update(['name' => 'Pro']);
        DB::table('plans')->whereRaw('LOWER(name) = ?', ['free'])->update(['name' => 'Gratis']);
    }

    public function down(): void
    {
        foreach (['plans', 'frames', 'stickers', 'photo_filters', 'photo_layouts'] as $table) {
            DB::table($table)->where('tier', 'pro')->update(['tier' => 'basic']);
        }
    }
};

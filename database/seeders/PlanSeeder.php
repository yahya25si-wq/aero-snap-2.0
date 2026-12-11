<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Tiga paket bawaan. Harga & durasi hanya diisi saat paket belum ada (admin bebas mengubahnya),
     * sedangkan deskripsi, fitur, dan tier diperbarui agar selalu sesuai versi aplikasi.
     */
    public function run(): void
    {
        $plans = [
            ['Gratis', 'free', 0, null, 'Cukup untuk mulai bikin photostrip.', false, 0, [
                'Akses studio foto', 'Layout dasar', 'Bingkai gratis', 'Filter dasar', 'Stiker pilihan', 'Unggah foto sendiri', 'Unduh hasil foto (standar)',
            ]],
            ['Pro', 'pro', 15000, 30, 'Lebih banyak pilihan, hasil lebih tajam.', false, 1, [
                'Semua fitur Gratis', 'Koleksi bingkai tambahan', 'Stiker premium', 'Filter tambahan', 'Layout eksklusif', 'Editing tambahan (saturasi, eksposur, jarak)', 'Unduh kualitas tinggi',
            ]],
            ['Premium', 'premium', 30000, 30, 'Seluruh isi studio, tanpa batas.', true, 2, [
                'Semua fitur Pro', 'Seluruh bingkai premium', 'Seluruh stiker & filter', 'Semua layout eksklusif', 'Editing lanjutan (suhu warna, geser & potong)', 'Unduh kualitas ultra',
            ]],
        ];

        foreach ($plans as [$name, $tier, $price, $days, $desc, $popular, $order, $features]) {
            $plan = Plan::firstOrNew(['name' => $name]);
            if (! $plan->exists) {
                $plan->price = $price;
                $plan->duration_days = $days;
                $plan->is_active = true;
            }
            $plan->fill(['tier' => $tier, 'description' => $desc, 'is_popular' => $popular, 'sort_order' => $order, 'features' => $features])->save();
        }
    }
}

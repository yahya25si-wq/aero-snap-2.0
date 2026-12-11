<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the first administrator from environment variables.
 * Admins can never register through the public form.
 *   ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set: no admin created.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = env('ADMIN_NAME', 'Administrator');
        $user->password = $password;       // hashed by the model cast
        $user->role = 'admin';
        $user->email_verified_at ??= now();
        $user->save();
    }
}

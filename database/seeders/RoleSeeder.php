<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default admin user if it doesn't exist.
        // Update email/password in .env if desired.
        $email = env('FINDIT_ADMIN_EMAIL', 'admin@findit.local');
        $password = env('FINDIT_ADMIN_PASSWORD', 'password');

        $admin = User::query()->where('email', $email)->first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'FindIt Admin',
                'email' => $email,
                'password' => bcrypt($password),
                'role' => 'admin',
            ]);
        } else {
            $admin->update(['role' => 'admin']);
        }
    }
}


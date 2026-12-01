<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        // Never create a predictable privileged account if deployment secrets are absent.
        if (!$email || !$password) {
            return;
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Administrator'),
                'phone' => env('SUPER_ADMIN_PHONE'),
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
    }
}

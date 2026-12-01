<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JamaahDemoSeeder extends Seeder
{
    /**
     * Create the local demo jamaah account when it does not already exist.
     * Existing jamaah accounts and registrations are never reset by db:seed.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'jamaah@example.com'],
            [
                'name' => 'Jamaah',
                'phone' => '6281234567890',
                'password' => Hash::make('Jamaah123!'),
                'role' => 'jamaah',
                'email_verified_at' => now(),
            ]
        );
    }
}

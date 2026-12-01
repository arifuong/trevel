<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Buat akun admin default untuk testing.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@zeintour.com'],
            [
                'name' => 'Administrator Zein Tour',
                'phone' => '6281234567890',
                'password' => Hash::make('admin123'), // Jangan lupa ubah di production!
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'agen@zeintour.com'],
            [
                'name' => 'Agen Demo Zein Tour',
                'phone' => '6281234000001',
                'password' => Hash::make('agen123'),
                'role' => 'agen',
                'agent_code' => 'ZEINDEMO',
                'agent_status' => 'approved',
                'agent_approved_at' => now(),
            ]
        );
    }
}

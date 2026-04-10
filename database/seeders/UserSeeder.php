<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Buat admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Buat pembeli
        User::create([
            'name' => 'Pembeli Satu',
            'email' => 'pembeli@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pembeli'
        ]);

        // Buat pembeli kedua (opsional)
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pembeli'
        ]);

        $this->command->info('Seeder User berhasil!');
        $this->command->info('Admin: admin@example.com / password123');
        $this->command->info('Pembeli: pembeli@example.com / password123');
    }
}
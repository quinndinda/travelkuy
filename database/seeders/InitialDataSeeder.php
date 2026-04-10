<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Flight;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        // Buat admin jika belum ada
        User::firstOrCreate(
            ['email' => 'admin@travelkuy.com'],
            [
                'name' => 'Admin Travelkuy',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Buat contoh tiket (bukan dummy, ini data real untuk demo)
        $flights = [
            [
                'nama_pesawat' => 'Garuda Indonesia GA-001',
                'gambar' => null,
                'harga' => 1500000,
                'deskripsi' => 'Penerbangan langsung Jakarta - Bali, fasilitas makan dan bagasi 20kg.',
                'stok' => 50,
            ],
            [
                'nama_pesawat' => 'Lion Air JT-202',
                'gambar' => null,
                'harga' => 850000,
                'deskripsi' => 'Ekonomi premium dengan kursi lebih luas. Rute Surabaya - Makassar.',
                'stok' => 30,
            ],
            [
                'nama_pesawat' => 'Citilink QG-303',
                'gambar' => null,
                'harga' => 600000,
                'deskripsi' => 'Penerbangan hemat Jakarta - Yogyakarta, tanpa bagasi tercatat.',
                'stok' => 100,
            ]
        ];

        foreach ($flights as $flight) {
            Flight::firstOrCreate(['nama_pesawat' => $flight['nama_pesawat']], $flight);
        }
    }
}
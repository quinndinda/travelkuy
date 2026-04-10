<?php

namespace Database\Seeders;

use App\Models\Flight;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    public function run()
    {
        $flights = [
            [
                'nama_pesawat' => 'Boeing 737-800NG',
                'maskapai' => 'Garuda Indonesia',
                'rute_asal' => 'Jakarta (CGK) - Soekarno Hatta',
                'rute_tujuan' => 'Bali (DPS) - Ngurah Rai',
                'tanggal_keberangkatan' => '2026-05-15',
                'jam_keberangkatan' => '08:00:00',
                'harga' => 1200000,
                'deskripsi' => 'Penerbangan langsung Jakarta ke Bali. Fasilitas: bagasi 20kg, meal, dan entertainment.',
                'stok' => 50
            ],
            [
                'nama_pesawat' => 'Airbus A330-300',
                'maskapai' => 'Citilink',
                'rute_asal' => 'Surabaya (SUB) - Juanda',
                'rute_tujuan' => 'Singapore (SIN) - Changi',
                'tanggal_keberangkatan' => '2026-05-16',
                'jam_keberangkatan' => '10:30:00',
                'harga' => 1800000,
                'deskripsi' => 'Penerbangan internasional Surabaya ke Singapura. Fasilitas: bagasi 30kg, meal, dan lounge access.',
                'stok' => 40
            ],
            [
                'nama_pesawat' => 'Boeing 777-300ER',
                'maskapai' => 'Lion Air',
                'rute_asal' => 'Jakarta (CGK) - Soekarno Hatta',
                'rute_tujuan' => 'Medan (KNO) - Kualanamu',
                'tanggal_keberangkatan' => '2026-05-17',
                'jam_keberangkatan' => '14:00:00',
                'harga' => 950000,
                'deskripsi' => 'Penerbangan langsung Jakarta ke Medan. Fasilitas: bagasi 15kg, snack ringan.',
                'stok' => 60
            ],
            [
                'nama_pesawat' => 'Airbus A320neo',
                'maskapai' => 'Batik Air',
                'rute_asal' => 'Yogyakarta (YIA) - Yogyakarta',
                'rute_tujuan' => 'Bali (DPS) - Ngurah Rai',
                'tanggal_keberangkatan' => '2026-05-18',
                'jam_keberangkatan' => '07:15:00',
                'harga' => 850000,
                'deskripsi' => 'Penerbangan pagi Yogyakarta ke Bali. Fasilitas: bagasi 20kg, meal.',
                'stok' => 45
            ],
            [
                'nama_pesawat' => 'Boeing 787 Dreamliner',
                'maskapai' => 'Singapore Airlines',
                'rute_asal' => 'Jakarta (CGK) - Soekarno Hatta',
                'rute_tujuan' => 'Tokyo (NRT) - Narita',
                'tanggal_keberangkatan' => '2026-05-20',
                'jam_keberangkatan' => '23:55:00',
                'harga' => 4500000,
                'deskripsi' => 'Penerbangan internasional Jakarta ke Tokyo. Fasilitas: bagasi 30kg, meal premium, entertainment, lounge.',
                'stok' => 25
            ],
            [
                'nama_pesawat' => 'ATR 72-600',
                'maskapai' => 'Wings Air',
                'rute_asal' => 'Surabaya (SUB) - Juanda',
                'rute_tujuan' => 'Lombok (LOP) - Lombok',
                'tanggal_keberangkatan' => '2026-05-21',
                'jam_keberangkatan' => '09:00:00',
                'harga' => 650000,
                'deskripsi' => 'Penerbangan regional Surabaya ke Lombok. Fasilitas: bagasi 10kg.',
                'stok' => 35
            ],
        ];

        foreach ($flights as $flight) {
            Flight::create($flight);
        }

        $this->command->info('Seeder Flight berhasil!');
    }
}
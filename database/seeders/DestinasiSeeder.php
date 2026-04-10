<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use Illuminate\Database\Seeder;

class DestinasiSeeder extends Seeder
{
    public function run()
    {
        $destinasi = [
            [
                'nama' => 'Bali',
                'lokasi' => 'Denpasar, Bali',
                'deskripsi' => 'Pantai eksotis, budaya kaya, dan sunset terindah',
                'harga' => 850000,
                'rating' => 4.8,
                'icon' => 'fa-umbrella-beach'
            ],
            [
                'nama' => 'Raja Ampat',
                'lokasi' => 'Papua Barat',
                'deskripsi' => 'Surga bawah laut dengan terumbu karang memukau',
                'harga' => 1200000,
                'rating' => 4.9,
                'icon' => 'fa-fish'
            ],
            [
                'nama' => 'Yogyakarta',
                'lokasi' => 'DIY Yogyakarta',
                'deskripsi' => 'Kota budaya dengan Candi Borobudur & Malioboro',
                'harga' => 650000,
                'rating' => 4.7,
                'icon' => 'fa-landmark'
            ],
            [
                'nama' => 'Lombok',
                'lokasi' => 'Nusa Tenggara Barat',
                'deskripsi' => 'Pantai indah dan pesona Gunung Rinjani',
                'harga' => 780000,
                'rating' => 4.6,
                'icon' => 'fa-mountain'
            ],
            [
                'nama' => 'Bandung',
                'lokasi' => 'Jawa Barat',
                'deskripsi' => 'Udara sejuk, kuliner enak, dan belanja hits',
                'harga' => 450000,
                'rating' => 4.5,
                'icon' => 'fa-cloud-sun'
            ],
            [
                'nama' => 'Labuan Bajo',
                'lokasi' => 'Nusa Tenggara Timur',
                'deskripsi' => 'Gerbang menuju Pulau Komodo & alam eksotis',
                'harga' => 1100000,
                'rating' => 4.9,
                'icon' => 'fa-dragon'
            ],
            [
                'nama' => 'Jakarta',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ibu kota dengan pusat bisnis & hiburan modern',
                'harga' => 550000,
                'rating' => 4.3,
                'icon' => 'fa-city'
            ],
            [
                'nama' => 'Malang',
                'lokasi' => 'Jawa Timur',
                'deskripsi' => 'Kota apel dengan wisata pegunungan indah',
                'harga' => 520000,
                'rating' => 4.6,
                'icon' => 'fa-apple-alt'
            ],
            [
                'nama' => 'Padang',
                'lokasi' => 'Sumatera Barat',
                'deskripsi' => 'Kuliner rendang dan pantai Air Manis',
                'harga' => 680000,
                'rating' => 4.4,
                'icon' => 'fa-utensils'
            ],
            [
                'nama' => 'Manado',
                'lokasi' => 'Sulawesi Utara',
                'deskripsi' => 'Taman Laut Bunaken yang mendunia',
                'harga' => 950000,
                'rating' => 4.7,
                'icon' => 'fa-water'
            ],
            [
                'nama' => 'Semarang',
                'lokasi' => 'Jawa Tengah',
                'deskripsi' => 'Kota lumpia dengan wisata Kota Lama',
                'harga' => 580000,
                'rating' => 4.4,
                'icon' => 'fa-church'
            ],
            [
                'nama' => 'Medan',
                'lokasi' => 'Sumatera Utara',
                'deskripsi' => 'Gerbang menuju Danau Toba & kuliner lezat',
                'harga' => 720000,
                'rating' => 4.5,
                'icon' => 'fa-water'
            ],
        ];

        foreach ($destinasi as $item) {
            Destinasi::create($item);
        }

        $this->command->info('✅ 12 Destinasi berhasil ditambahkan!');
    }
}
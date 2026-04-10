@extends('layouts.app')

@section('title', 'Home - Travelkuy')

@section('content')
<style>
    /* Warna biru muda lucu */
    :root {
        --pastel-blue: #a8d8ff;
        --soft-blue: #cce7ff;
        --baby-blue: #d4eaff;
        --sky-light: #e3f2fd;
        --accent-blue: #5dade2;
        --deep-blue: #3498db;
        --card-blue: #cce7ff;
    }

    .hero-section {
        background: linear-gradient(135deg, #d4eaff 0%, #a8d8ff 100%);
        border-radius: 0 0 50px 50px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: "✈️ ☁️ 🌊";
        position: absolute;
        font-size: 120px;
        opacity: 0.1;
        bottom: 0;
        right: 0;
        pointer-events: none;
    }

    .hero-section h1 {
        background: linear-gradient(135deg, #2c3e50, #3498db);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #5dade2, #3498db);
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: bold;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(52,152,219,0.3);
        background: linear-gradient(135deg, #3498db, #2c81ba);
    }

    /* Card warna biru */
    .destinasi-card {
        border: none;
        border-radius: 20px;
        background: linear-gradient(135deg, #b8deff, #a8d8ff);
        transition: all 0.3s ease;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        cursor: pointer;
    }

    .destinasi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(93,173,226,0.3);
        background: linear-gradient(135deg, #cce7ff, #b8deff);
    }

    /* Animasi Logo */
    .logo-animation {
        width: 80px;
        height: 80px;
        margin: 20px auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.3);
        border-radius: 50%;
        animation: bounce 2s ease-in-out infinite;
    }

    .logo-animation i {
        font-size: 50px;
        color: #0c2461;
        animation: spin 4s linear infinite;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Animasi icon di dalam card */
    .card-icon {
        width: 60px;
        height: 60px;
        margin: 15px auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.4);
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .destinasi-card:hover .card-icon {
        transform: scale(1.1);
        background: rgba(255,255,255,0.6);
    }

    .card-icon i {
        font-size: 35px;
        color: #0c2461;
        transition: all 0.3s ease;
    }

    .destinasi-card:hover .card-icon i {
        animation: pulse 0.5s ease;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .badge-rating {
        background: linear-gradient(135deg, #ffd700, #ffed4a);
        color: #856404;
        border-radius: 20px;
        padding: 5px 12px;
        font-weight: bold;
        font-size: 0.8rem;
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .harga-text {
        color: #0c2461;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: bold;
        background: linear-gradient(135deg, #2c3e50, #3498db);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-bottom: 0.5rem;
    }

    .section-subtitle {
        color: #5dade2;
        font-size: 1.1rem;
    }

    .card-title {
        color: #0c2461;
        text-align: center;
        margin-top: 10px;
    }

    .card-text {
        color: #1e3799 !important;
        text-align: center;
        font-size: 0.85rem;
        padding: 0 10px;
    }

    .text-muted {
        color: #2c3e50 !important;
        opacity: 0.8;
        text-align: center;
    }

    .lokasi-text {
        text-align: center;
        margin-bottom: 8px;
    }

    .harga-box {
        text-align: center;
        margin-top: 15px;
        padding-top: 10px;
        border-top: 1px solid #90caf9;
    }

    /* Dekorasi lucu */
    .cloud-decoration {
        position: absolute;
        pointer-events: none;
        font-size: 60px;
        opacity: 0.2;
    }

    /* Footer animasi */
    .footer-icon {
        display: inline-block;
        animation: float 3s ease-in-out infinite;
        margin: 0 5px;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
</style>

<div class="hero-section">
    <div class="container text-center py-5 position-relative">
        <div class="cloud-decoration" style="top: 20px; left: 20px;">☁️</div>
        <div class="cloud-decoration" style="bottom: 20px; right: 30px;">☁️</div>
        <div class="cloud-decoration" style="top: 50%; right: 10%;">🌟</div>
        
        <div class="logo-animation">
            <i class="fas fa-plane"></i>
        </div>
        
        <h1 class="display-1 fw-bold">Travelkuy</h1>
        <p class="lead fs-3 fw-semibold" style="color: #2c3e50;">
            <i class="fas fa-ticket-alt"></i> Pemesanan Tiket Pesawat Cepat & Terpercaya <i class="fas fa-check-circle"></i>
        </p>
        <p class="mb-4" style="color: #34495e; font-size: 1.2rem;">
            Nikmati perjalanan Anda dengan harga terbaik dan layanan terbaik!
        </p>
        <a href="{{ route('flights.index') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-paper-plane"></i> Mulai Pemesanan →
        </a>
    </div>
</div>

<!-- Section Destinasi Populer -->
<div class="container my-5">
    <div class="text-center mb-5">
        <i class="fas fa-globe-asia" style="font-size: 3rem; color: #3498db;"></i>
        <i class="fas fa-star" style="font-size: 2rem; color: #ffd700;"></i>
        <h2 class="section-title">Destinasi Populer</h2>
        <p class="section-subtitle">Tempat favorit yang paling banyak dipilih traveler</p>
        <div style="width: 80px; height: 3px; background: linear-gradient(90deg, #a8d8ff, #3498db); margin: 10px auto;"></div>
    </div>

    <div class="row g-4">
        @php
            // Ambil data dari database terlebih dahulu
            $destinasiFromDB = App\Models\Destinasi::all();
            
            // Data hardcoded sebagai cadangan jika database kosong
            $destinasiHardcoded = [
                [
                    'nama' => 'Bali',
                    'lokasi' => 'Denpasar, Bali',
                    'deskripsi' => 'Pantai eksotis, budaya kaya, dan sunset terindah',
                    'harga' => 850000,
                    'rating' => 4.8,
                    'icon' => 'fas fa-umbrella-beach'
                ],
                [
                    'nama' => 'Raja Ampat',
                    'lokasi' => 'Papua Barat',
                    'deskripsi' => 'Surga bawah laut dengan terumbu karang memukau',
                    'harga' => 1200000,
                    'rating' => 4.9,
                    'icon' => 'fas fa-fish'
                ],
                [
                    'nama' => 'Yogyakarta',
                    'lokasi' => 'DIY Yogyakarta',
                    'deskripsi' => 'Kota budaya dengan Candi Borobudur & Malioboro',
                    'harga' => 650000,
                    'rating' => 4.7,
                    'icon' => 'fas fa-landmark'
                ],
                [
                    'nama' => 'Lombok',
                    'lokasi' => 'Nusa Tenggara Barat',
                    'deskripsi' => 'Pantai indah dan pesona Gunung Rinjani',
                    'harga' => 780000,
                    'rating' => 4.6,
                    'icon' => 'fas fa-mountain'
                ],
                [
                    'nama' => 'Bandung',
                    'lokasi' => 'Jawa Barat',
                    'deskripsi' => 'Udara sejuk, kuliner enak, dan belanja hits',
                    'harga' => 450000,
                    'rating' => 4.5,
                    'icon' => 'fas fa-cloud-sun'
                ],
                [
                    'nama' => 'Labuan Bajo',
                    'lokasi' => 'Nusa Tenggara Timur',
                    'deskripsi' => 'Gerbang menuju Pulau Komodo & alam eksotis',
                    'harga' => 1100000,
                    'rating' => 4.9,
                    'icon' => 'fas fa-dragon'
                ],
                [
                    'nama' => 'Jakarta',
                    'lokasi' => 'DKI Jakarta',
                    'deskripsi' => 'Ibu kota dengan pusat bisnis & hiburan modern',
                    'harga' => 550000,
                    'rating' => 4.3,
                    'icon' => 'fas fa-city'
                ],
                [
                    'nama' => 'Malang',
                    'lokasi' => 'Jawa Timur',
                    'deskripsi' => 'Kota apel dengan wisata pegunungan indah',
                    'harga' => 520000,
                    'rating' => 4.6,
                    'icon' => 'fas fa-apple-alt'
                ],
                [
                    'nama' => 'Padang',
                    'lokasi' => 'Sumatera Barat',
                    'deskripsi' => 'Kuliner rendang dan pantai Air Manis',
                    'harga' => 680000,
                    'rating' => 4.4,
                    'icon' => 'fas fa-utensils'
                ],
                [
                    'nama' => 'Manado',
                    'lokasi' => 'Sulawesi Utara',
                    'deskripsi' => 'Taman Laut Bunaken yang mendunia',
                    'harga' => 950000,
                    'rating' => 4.7,
                    'icon' => 'fas fa-water'
                ],
                [
                    'nama' => 'Semarang',
                    'lokasi' => 'Jawa Tengah',
                    'deskripsi' => 'Kota lumpia dengan wisata Kota Lama',
                    'harga' => 580000,
                    'rating' => 4.4,
                    'icon' => 'fas fa-church'
                ],
                [
                    'nama' => 'Medan',
                    'lokasi' => 'Sumatera Utara',
                    'deskripsi' => 'Gerbang menuju Danau Toba & kuliner lezat',
                    'harga' => 720000,
                    'rating' => 4.5,
                    'icon' => 'fas fa-water'
                ]
            ];
            
            // Gunakan data dari database jika ada, jika tidak gunakan hardcoded
            $destinasi = $destinasiFromDB->count() > 0 ? $destinasiFromDB : collect($destinasiHardcoded);
        @endphp

        @foreach($destinasi as $item)
        <div class="col-md-4 col-lg-3">
            <div class="card destinasi-card h-100">
                <div class="card-icon">
                    <i class="fas {{ $item->icon ?? $item['icon'] }}"></i>
                </div>
                <span class="badge-rating">
                    <i class="fas fa-star"></i> {{ $item->rating ?? $item['rating'] }}
                </span>
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-2">
                        {{ $item->nama ?? $item['nama'] }}
                    </h5>
                    <p class="text-muted small lokasi-text">
                        <i class="fas fa-map-marker-alt"></i> {{ $item->lokasi ?? $item['lokasi'] }}
                    </p>
                    <p class="card-text">
                        {{ $item->deskripsi ?? $item['deskripsi'] }}
                    </p>
                    <div class="harga-box">
                        <span class="text-muted small">Mulai dari</span>
                        <h6 class="harga-text mb-0">Rp {{ number_format($item->harga ?? $item['harga'], 0, ',', '.') }}</h6>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Footer dekoratif dengan animasi -->
<div class="text-center py-4 mt-4" style="background: linear-gradient(135deg, #e3f2fd, #d4eaff); border-radius: 50px 50px 0 0;">
    <p class="mb-0" style="color: #2c3e50;">
        <i class="fas fa-gem"></i> Travelkuy - Ikuti perjalananmu dengan kebahagiaan <i class="fas fa-heart" style="color: #ff6b6b;"></i>
    </p>
    <div class="mt-2">
        <span class="footer-icon"><i class="fas fa-smile-wink"></i></span>
        <span class="footer-icon"><i class="fas fa-star"></i></span>
        <span class="footer-icon"><i class="fas fa-plane"></i></span>
        <span class="footer-icon"><i class="fas fa-water"></i></span>
        <span class="footer-icon"><i class="fas fa-umbrella-beach"></i></span>
    </div>
</div>
@endsection
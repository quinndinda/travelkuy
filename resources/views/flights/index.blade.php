@extends('layouts.app')

@section('title', 'Cari Tiket Pesawat - Travelkuy')

@section('content')
<style>
    .search-section {
        background: linear-gradient(135deg, #d4eaff, #a8d8ff);
        border-radius: 30px;
        padding: 30px;
        margin-bottom: 40px;
    }
    
    .search-title {
        color: #2c3e50;
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
    }
    
    .form-search {
        background: white;
        border-radius: 20px;
        padding: 20px;
    }
    
    .form-control, .form-select {
        border: 2px solid #d4eaff;
        border-radius: 12px;
        padding: 10px 15px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #5dade2;
        box-shadow: 0 0 0 3px rgba(93, 173, 226, 0.2);
    }
    
    .btn-search {
        background: linear-gradient(135deg, #5dade2, #3498db);
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
        font-weight: bold;
        width: 100%;
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
    }
    
    .flight-card {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border: none;
        border-radius: 20px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .flight-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(52,152,219,0.2);
    }
    
    .route-info {
        background: linear-gradient(135deg, #e3f2fd, #d4eaff);
        border-radius: 15px;
        padding: 10px 15px;
    }
    
    .btn-book {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: bold;
    }
    
    .btn-book:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }
    
    .price-text {
        color: #2c3e50;
        font-size: 1.3rem;
        font-weight: bold;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px;
        background: white;
        border-radius: 30px;
    }
    
    .badge-maskapai {
        background: linear-gradient(135deg, #3498db, #2980b9);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: white;
    }
</style>

<div class="container py-4">
    <!-- Search Section -->
    <div class="search-section">
        <h3 class="search-title">
            <i class="fas fa-search"></i> Cari Penerbangan
        </h3>
        
        <form method="GET" action="{{ route('flights.index') }}" class="form-search">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-plane-departure"></i> Dari
                    </label>
                    <select name="rute_asal" class="form-select">
                        <option value="">-- Pilih Bandara Asal --</option>
                        @foreach($bandaraAsal as $asal)
                            <option value="{{ $asal }}" {{ request('rute_asal') == $asal ? 'selected' : '' }}>
                                {{ $asal }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-plane-arrival"></i> Ke
                    </label>
                    <select name="rute_tujuan" class="form-select">
                        <option value="">-- Pilih Bandara Tujuan --</option>
                        @foreach($bandaraTujuan as $tujuan)
                            <option value="{{ $tujuan }}" {{ request('rute_tujuan') == $tujuan ? 'selected' : '' }}>
                                {{ $tujuan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-calendar"></i> Tanggal
                    </label>
                    <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">
                        <i class="fas fa-building"></i> Maskapai
                    </label>
                    <select name="maskapai" class="form-select">
                        <option value="">-- Semua --</option>
                        @foreach($maskapaiList as $maskapai)
                            <option value="{{ $maskapai }}" {{ request('maskapai') == $maskapai ? 'selected' : '' }}>
                                {{ $maskapai }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-search text-white">
                        <i class="fas fa-search"></i> Cari Tiket
                    </button>
                </div>
            </div>
            
            @if(request()->anyFilled(['rute_asal', 'rute_tujuan', 'tanggal', 'maskapai']))
                <div class="text-center mt-3">
                    <a href="{{ route('flights.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
                        <i class="fas fa-times"></i> Reset Filter
                    </a>
                </div>
            @endif
        </form>
    </div>
    
    <!-- Results -->
    @if($flights->count() > 0)
        <div class="mb-3">
            <p class="text-muted">Menampilkan <strong>{{ $flights->total() }}</strong> jadwal penerbangan</p>
        </div>
        
        @foreach($flights as $flight)
        <div class="flight-card">
            <div class="row g-0 p-3 align-items-center">
                <div class="col-md-1 text-center">
                    <i class="fas fa-plane" style="font-size: 40px; color: #3498db;"></i>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-1">{{ $flight->nama_pesawat }}</h5>
                    <span class="badge-maskapai">
                        <i class="fas fa-building"></i> {{ $flight->maskapai }}
                    </span>
                </div>
                <div class="col-md-4">
                    <div class="route-info text-center">
                        <div class="row align-items-center">
                            <div class="col-5">
                                <strong>{{ $flight->rute_asal }}</strong>
                                <small class="d-block text-muted">{{ $flight->jam_formatted }}</small>
                            </div>
                            <div class="col-2">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <div class="col-5">
                                <strong>{{ $flight->rute_tujuan }}</strong>
                                <small class="d-block text-muted">~ +{{ rand(1, 3) }} jam</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 text-center">
                    <div>{{ $flight->tanggal_formatted }}</div>
                    <small class="text-muted">
                        <i class="fas fa-chair"></i> {{ $flight->stok }} kursi
                    </small>
                </div>
                <div class="col-md-2 text-end">
                    <div class="price-text">Rp {{ number_format($flight->harga, 0, ',', '.') }}</div>
                    <small class="text-muted">/orang</small>
                    <a href="{{ route('flights.show', $flight) }}" class="btn btn-book text-white mt-2 d-block">
                        <i class="fas fa-shopping-cart"></i> Pesan
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        
        <div class="d-flex justify-content-center mt-4">
            {{ $flights->withQueryString()->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-search" style="font-size: 60px; color: #3498db; opacity: 0.5;"></i>
            <h4 class="mt-3">Tidak ada jadwal penerbangan</h4>
            <p class="text-muted">Coba ubah filter pencarian Anda, atau cari dengan tanggal yang berbeda.</p>
            <a href="{{ route('flights.index') }}" class="btn btn-primary rounded-3">
                <i class="fas fa-sync"></i> Reset Filter
            </a>
        </div>
    @endif
</div>
@endsection
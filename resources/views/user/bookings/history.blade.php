@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
<style>
    .history-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 25px;
    }
    
    .booking-card {
        background: white;
        border-radius: 20px;
        margin-bottom: 20px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.3s;
    }
    
    .booking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(52,152,219,0.2);
    }
    
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-pending {
        background: #ffd700;
        color: #856404;
    }
    
    .status-paid, .status-success {
        background: #27ae60;
        color: white;
    }
    
    .status-completed {
        background: #3498db;
        color: white;
    }
    
    .status-cancelled {
        background: #e74c3c;
        color: white;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px;
    }
    
    .empty-state i {
        font-size: 60px;
        color: #bdc3c7;
    }
</style>

<div class="container py-4">
    <div class="history-container">
        <h2 class="mb-4" style="color: #2c3e50;">
            <i class="fas fa-history"></i> Riwayat Pemesanan
        </h2>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if(isset($bookings) && $bookings->count() > 0)
            @foreach($bookings as $booking)
            <div class="booking-card">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h5 class="mb-1">{{ $booking->flight->nama_pesawat ?? '-' }}</h5>
                        <small class="text-muted">{{ $booking->flight->maskapai ?? '-' }}</small>
                    </div>
                    <div class="col-md-3">
                        <div>
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            <small>{{ $booking->flight->rute_asal ?? '-' }} → {{ $booking->flight->rute_tujuan ?? '-' }}</small>
                        </div>
                        <div class="mt-1">
                            <i class="far fa-calendar-alt text-primary"></i>
                            <small>{{ \Carbon\Carbon::parse($booking->flight->tanggal_keberangkatan)->translatedFormat('d M Y') ?? '-' }}</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="fw-bold">Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</div>
                        <small class="text-muted">{{ $booking->qty ?? 1}} kursi</small>
                    </div>
                    <div class="col-md-2">
                        @php
                            $statusClass = 'status-pending';
                            $statusText = 'Pending';
                            if($booking->payment_status == 'paid' || $booking->status == 'paid') {
                                $statusClass = 'status-success';
                                $statusText = 'SUCCESS';
                            } elseif($booking->status == 'completed') {
                                $statusClass = 'status-completed';
                                $statusText = 'Completed';
                            } elseif($booking->status == 'cancelled') {
                                $statusClass = 'status-cancelled';
                                $statusText = 'Cancelled';
                            }
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            @if($statusText == 'SUCCESS')
                                <i class="fas fa-check-circle"></i>
                            @elseif($statusText == 'Pending')
                                <i class="fas fa-clock"></i>
                            @endif
                            {{ $statusText }}
                        </span>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="{{ route('user.bookings.detail', $booking->id) }}" class="btn btn-primary btn-sm rounded-3">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            
            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-ticket-alt"></i>
                <h4 class="mt-3">Belum ada pemesanan</h4>
                <p class="text-muted">Anda belum melakukan pemesanan tiket apapun.</p>
                <a href="{{ route('flights.index') }}" class="btn btn-primary rounded-3">
                    <i class="fas fa-plane"></i> Pesan Tiket Sekarang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
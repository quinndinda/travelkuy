@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')
<style>
    .detail-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 30px;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .info-section {
        background: linear-gradient(135deg, #e3f2fd, #d4eaff);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-label {
        font-weight: 600;
        color: #2c3e50;
        width: 150px;
        display: inline-block;
    }
    
    .status-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: bold;
    }
    
    .btn-update {
        background: linear-gradient(135deg, #3498db, #2980b9);
        border: none;
        border-radius: 12px;
        padding: 10px 25px;
    }
</style>

<div class="container py-4">
    <div class="detail-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: #2c3e50;">
                <i class="fas fa-info-circle"></i> Detail Pemesanan
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary rounded-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if(isset($booking))
            <div class="info-section">
                <h5 class="mb-3"><i class="fas fa-user"></i> Informasi Customer</h5>
                <p><span class="info-label">Nama:</span> {{ $booking->user->name ?? '-' }}</p>
                <p><span class="info-label">Email:</span> {{ $booking->user->email ?? '-' }}</p>
                <p><span class="info-label">No. Telepon:</span> {{ $booking->customer_phone ?? '-' }}</p>
            </div>
            
            <div class="info-section">
                <h5 class="mb-3"><i class="fas fa-ticket-alt"></i> Informasi Pemesanan</h5>
                <p><span class="info-label">Kode Booking:</span> <strong>{{ $booking->booking_code ?? '-' }}</strong></p>
                <p><span class="info-label">Tanggal Pemesanan:</span> {{ $booking->created_at->format('d F Y H:i') }}</p>
                <p><span class="info-label">Total Harga:</span> <strong class="text-primary">Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</strong></p>
                <p><span class="info-label">Status:</span> 
                    @php
                        $statusClass = 'badge-warning';
                        $statusText = 'Pending';
                        if($booking->status == 'paid') {
                            $statusClass = 'badge-info';
                            $statusText = 'Paid';
                        } elseif($booking->status == 'completed') {
                            $statusClass = 'badge-success';
                            $statusText = 'Completed';
                        } elseif($booking->status == 'cancelled') {
                            $statusClass = 'badge-danger';
                            $statusText = 'Cancelled';
                        }
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                </p>
            </div>
            
            <div class="info-section">
                <h5 class="mb-3"><i class="fas fa-plane"></i> Detail Penerbangan</h5>
                @if($booking->flight)
                    <p><span class="info-label">Pesawat:</span> {{ $booking->flight->nama_pesawat ?? '-' }}</p>
                    <p><span class="info-label">Maskapai:</span> {{ $booking->flight->maskapai ?? '-' }}</p>
                    <p><span class="info-label">Rute:</span> {{ $booking->flight->rute_asal ?? '-' }} → {{ $booking->flight->rute_tujuan ?? '-' }}</p>
                    <p><span class="info-label">Tanggal:</span> {{ \Carbon\Carbon::parse($booking->flight->tanggal_keberangkatan)->format('d F Y') ?? '-' }}</p>
                    <p><span class="info-label">Jam:</span> {{ $booking->flight->jam_keberangkatan ?? '-' }}</p>
                    <p><span class="info-label">Jumlah Tiket:</span> {{ $booking->qty ?? 1 }} kursi</p>
                @else
                    <p class="text-muted">Data penerbangan tidak tersedia</p>
                @endif
            </div>
            
            <div class="text-center mt-4">
                <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select d-inline w-auto" style="display: inline-block; width: auto;">
                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary rounded-3">
                        <i class="fas fa-sync-alt"></i> Update Status
                    </button>
                </form>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle" style="font-size: 60px; color: #e74c3c;"></i>
                <h4 class="mt-3">Data tidak ditemukan</h4>
                <p class="text-muted">Pemesanan yang Anda cari tidak ada.</p>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-primary rounded-3">Kembali</a>
            </div>
        @endif
    </div>
</div>
@endsection
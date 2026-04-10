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
    
    .status-badge {
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 1rem;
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
    
    .bank-info {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 15px;
        margin-top: 15px;
    }
    
    .success-icon {
        font-size: 60px;
        color: #27ae60;
        margin-bottom: 15px;
    }
</style>

<div class="container py-4">
    <div class="detail-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color: #2c3e50;">
                <i class="fas fa-ticket-alt"></i> Detail Pemesanan
            </h2>
            <a href="{{ route('user.bookings.history') }}" class="btn btn-secondary rounded-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        <div class="info-section">
            <div class="text-center mb-3">
                <h4>Kode Booking: <strong class="text-primary">{{ $booking->booking_code }}</strong></h4>
                
                @if($booking->payment_status == 'paid' || $booking->status == 'paid')
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <span class="status-badge status-success">
                        <i class="fas fa-check"></i> PEMBAYARAN SUCCESS
                    </span>
                    <p class="mt-2 text-success">Pembayaran Anda telah berhasil dikonfirmasi!</p>
                @else
                    <span class="status-badge status-pending">
                        <i class="fas fa-clock"></i> MENUNGGU PEMBAYARAN
                    </span>
                @endif
            </div>
        </div>
        
        <div class="info-section">
            <h5><i class="fas fa-plane"></i> Detail Penerbangan</h5>
            <table class="table table-borderless">
                <tr>
                    <td width="30%">Pesawat</td>
                    <td><strong>{{ $booking->flight->nama_pesawat ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <td>Maskapai</td>
                    <td>{{ $booking->flight->maskapai ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Rute</td>
                    <td>{{ $booking->flight->rute_asal ?? '-' }} → {{ $booking->flight->rute_tujuan ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tanggal Keberangkatan</td>
                    <td>{{ \Carbon\Carbon::parse($booking->flight->tanggal_keberangkatan)->translatedFormat('l, d F Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jam Keberangkatan</td>
                    <td>{{ $booking->flight->jam_keberangkatan ?? '-' }} WIB</td>
                </tr>
                <tr>
                    <td>Jumlah Tiket</td>
                    <td><strong>{{ $booking->qty }} kursi</strong></td>
                </tr>
                <tr>
                    <td>Total Harga</td>
                    <td><strong class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>
        
        <div class="info-section">
            <h5><i class="fas fa-credit-card"></i> Informasi Pembayaran</h5>
            <table class="table table-borderless">
                <tr>
                    <td width="30%">Metode Pembayaran</td>
                    <td>
                        @if($booking->payment_method == 'bca')
                            <i class="fas fa-university"></i> Transfer Bank BCA
                        @else
                            <i class="fas fa-money-bill-wave"></i> Tunai / Cash
                        @endif
                     </td>
                </tr>
                <tr>
                    <td>Status Pembayaran</td>
                    <td>
                        @if($booking->payment_status == 'paid')
                            <span class="badge bg-success">✅ SUCCESS</span>
                        @else
                            <span class="badge bg-warning text-dark">⏳ PENDING</span>
                        @endif
                     </td>
                </tr>
                <tr>
                    <td>Tanggal Pembayaran</td>
                    <td>{{ $booking->payment_date ? \Carbon\Carbon::parse($booking->payment_date)->format('d F Y H:i') : '-' }}</td>
                </tr>
            </table>
            
            @if($booking->payment_method == 'bca' && $booking->payment_status != 'paid')
                <div class="bank-info">
                    <h6><i class="fas fa-info-circle"></i> Informasi Transfer Bank BCA</h6>
                    <hr>
                    <p><strong>Bank:</strong> BCA (Bank Central Asia)</p>
                    <p><strong>Nomor Rekening:</strong> 123 456 7890</p>
                    <p><strong>Atas Nama:</strong> Travelkuy Indonesia</p>
                    <p><strong>Total Transfer:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    <div class="alert alert-warning mt-2">
                        <i class="fas fa-clock"></i> Batas waktu pembayaran: 1x24 jam
                    </div>
                </div>
            @endif
        </div>
        
        @if($booking->payment_status != 'paid')
            <div class="text-center mt-4">
                <a href="{{ route('user.bookings.payment', $booking) }}" class="btn btn-success rounded-3">
                    <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                </a>
            </div>
        @else
            <div class="text-center mt-4">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Terima kasih! Pembayaran Anda telah SUCCESS.
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
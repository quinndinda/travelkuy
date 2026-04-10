@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0"><i class="fas fa-upload"></i> Konfirmasi Pembayaran</h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-receipt" style="font-size: 50px; color: #3498db;"></i>
                        <h5 class="mt-2">Kode Booking: <strong>{{ $booking->booking_code }}</strong></h5>
                        <p>Total Pembayaran: <strong class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>
                    </div>
                    
                    <form action="{{ route('user.bookings.confirmPayment', $booking) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Transfer</label>
                            <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                            <small class="text-muted">Format: JPG, PNG, JPEG. Maks 2MB</small>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
                        </button>
                        <a href="{{ route('user.bookings.detail', $booking) }}" class="btn btn-secondary w-100 mt-2">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Konfirmasi Pembayaran</h4>
                </div>
                <div class="card-body">
                    <h5>Booking #{{ $booking->id }}</h5>
                    <p>Total yang harus dibayar: <strong>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></p>
                    
                    <hr>
                    
                    <form action="{{ route('user.bookings.confirmPayment', $booking) }}" method="POST">
                        @csrf
                        
                        @if($booking->metode_pembayaran == 'transfer')
                            <div class="alert alert-info">
                                <h6>Info Transfer Bank:</h6>
                                <p><strong>Bank BCA:</strong> 1234567890 a.n TravelKuy</p>
                                <p><strong>Bank Mandiri:</strong> 9876543210 a.n TravelKuy</p>
                                <p><strong>Bank BRI:</strong> 5555555555 a.n TravelKuy</p>
                                <hr>
                                <p class="mb-0 text-danger">* Setelah transfer, klik tombol konfirmasi di bawah</p>
                            </div>
                            
                            <div class="mb-3">
                                <label for="bukti_transfer" class="form-label">Bukti Transfer (Opsional)</label>
                                <input type="file" class="form-control" id="bukti_transfer" name="bukti_transfer">
                                <small class="text-muted">Upload bukti transfer dalam format JPG/PNG (maks 2MB)</small>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <h6>Pembayaran Tunai:</h6>
                                <p>Silakan datang ke kantor kami untuk melakukan pembayaran tunai.</p>
                                <p><strong>Alamat:</strong> Jl. Contoh No. 123, Jakarta Pusat</p>
                                <p><strong>Jam Operasional:</strong> Senin - Jumat, 09:00 - 17:00</p>
                            </div>
                        @endif
                        
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('user.bookings.detail', $booking) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
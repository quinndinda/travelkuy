@extends('layouts.app')

@section('title', 'Detail Penerbangan - ' . $flight->nama_pesawat)

@section('content')
<style>
    .detail-card {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border: none;
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        overflow: hidden;
    }
    
    .info-section {
        background: linear-gradient(135deg, #e3f2fd, #d4eaff);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .info-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #5dade2, #3498db);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
    }
    
    .price-large {
        font-size: 2rem;
        font-weight: bold;
        color: #2c3e50;
    }
    
    .btn-order {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border: none;
        border-radius: 15px;
        padding: 15px;
        font-size: 1.2rem;
        font-weight: bold;
        width: 100%;
    }
    
    .btn-order:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(46, 204, 113, 0.4);
    }
    
    .payment-method {
        border: 2px solid #d4eaff;
        border-radius: 15px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
        background: white;
    }
    
    .payment-method:hover {
        border-color: #3498db;
        background: #f8fbff;
    }
    
    .payment-method.active {
        border-color: #27ae60;
        background: linear-gradient(135deg, #e8f8f5, #d5f5e3);
    }
    
    .payment-method input[type="radio"] {
        margin-right: 10px;
        transform: scale(1.2);
    }
    
    .bank-details {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 15px;
        margin-top: 15px;
        display: none;
    }
    
    .bank-details.show {
        display: block;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .bank-logo {
        font-size: 30px;
        margin-right: 10px;
    }
    
    .copy-btn {
        background: #3498db;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 0.8rem;
        cursor: pointer;
    }
    
    .copy-btn:hover {
        background: #2980b9;
    }
</style>

<div class="container py-4">
    <div class="detail-card">
        <div class="row g-0">
            <div class="col-md-8 p-4">
                <h2 class="mb-3">{{ $flight->nama_pesawat }}</h2>
                <p class="text-muted mb-4">{{ $flight->maskapai }}</p>
                
                <div class="info-section">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-5 text-center py-3">
                            <div class="info-icon mx-auto mb-2">
                                <i class="fas fa-plane-departure"></i>
                            </div>
                            <h5>Keberangkatan</h5>
                            <p class="mb-0"><strong>{{ $flight->rute_asal }}</strong></p>
                            <small>{{ \Carbon\Carbon::parse($flight->tanggal_keberangkatan)->translatedFormat('l, d F Y') }}</small>
                            <div><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($flight->jam_keberangkatan)->format('H:i') }} WIB</div>
                        </div>
                        
                        <div class="col-12 col-md-2 text-center py-3">
                            <i class="fas fa-long-arrow-alt-right" style="font-size: 30px; color: #3498db;"></i>
                        </div>
                        
                        <div class="col-12 col-md-5 text-center py-3">
                            <div class="info-icon mx-auto mb-2">
                                <i class="fas fa-plane-arrival"></i>
                            </div>
                            <h5>Tujuan</h5>
                            <p class="mb-0"><strong>{{ $flight->rute_tujuan }}</strong></p>
                            <small>Perkiraan tiba: + {{ rand(1, 3) }} jam</small>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5><i class="fas fa-info-circle"></i> Detail Penerbangan</h5>
                    <p>{{ $flight->deskripsi }}</p>
                    <hr>
                    <p><i class="fas fa-chair"></i> Stok kursi tersedia: <strong>{{ $flight->stok }} kursi</strong></p>
                </div>
            </div>
            
            <div class="col-md-4" style="background: linear-gradient(135deg, #a8d8ff, #cce7ff); padding: 30px;">
                <div class="text-center">
                    <h4>Harga Tiket</h4>
                    <div class="price-large">Rp {{ number_format($flight->harga, 0, ',', '.') }}</div>
                    <small class="text-muted">/ orang</small>
                    
                    <form action="{{ route('user.payment.add', $flight) }}" method="POST" class="mt-4" id="bookingForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Jumlah Tiket</label>
                            <input type="number" name="qty" id="qty" min="1" max="{{ $flight->stok }}" value="1" 
                                   class="form-control text-center" style="border-radius: 10px;" onchange="updateTotal()">
                        </div>
                        
                        <!-- Metode Pembayaran -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            
                            <!-- Bank BCA -->
                            <div class="payment-method" onclick="selectPayment('bca')">
                                <input type="radio" name="payment_method" id="payment_bca" value="bca" required>
                                <i class="fas fa-university bank-logo"></i>
                                <strong>Bank BCA</strong>
                                <small class="text-muted d-block mt-1">Transfer Bank BCA - Instan</small>
                            </div>
                            
                            <!-- Tunai -->
                            <div class="payment-method" onclick="selectPayment('cash')">
                                <input type="radio" name="payment_method" id="payment_cash" value="cash">
                                <i class="fas fa-money-bill-wave bank-logo"></i>
                                <strong>Tunai / Cash</strong>
                                <small class="text-muted d-block mt-1">Bayar langsung di loket/agen</small>
                            </div>
                        </div>
                        
                        <!-- Total Harga -->
                        <div class="mb-4 p-3 bg-white rounded-3">
                            <div class="d-flex justify-content-between">
                                <span>Total Harga:</span>
                                <strong class="text-primary" id="totalPriceDisplay">Rp {{ number_format($flight->harga, 0, ',', '.') }}</strong>
                            </div>
                            <input type="hidden" name="total_price" id="totalPrice" value="{{ $flight->harga }}">
                        </div>
                        
                        <button type="submit" class="btn btn-order text-white">
                            <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <a href="{{ route('flights.index') }}" class="btn btn-outline-secondary rounded-3 w-100">
                        <i class="fas fa-arrow-left"></i> Kembali ke Pencarian
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Informasi Bank BCA -->
<div class="modal fade" id="bankInfoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-university"></i> Informasi Transfer Bank BCA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-building" style="font-size: 50px; color: #3498db;"></i>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <td width="40%">Bank</td>
                        <td><strong>PT Bank Central Asia Tbk (BCA)</strong></td>
                    </tr>
                    <tr>
                        <td>Nomor Rekening</td>
                        <td>
                            <strong>123 456 7890</strong>
                            <button class="copy-btn ms-2" onclick="copyToClipboard('1234567890')">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Atas Nama</td>
                        <td><strong>Travelkuy Indonesia</strong></td>
                    </tr>
                    <tr>
                        <td>Cabang</td>
                        <td>Kantor Pusat Jakarta</td>
                    </tr>
                </table>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle"></i> Setelah melakukan transfer, silakan konfirmasi pembayaran Anda melalui halaman "Riwayat Pemesanan".
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function updateTotal() {
        let qty = document.getElementById('qty').value;
        let price = {{ $flight->harga }};
        let total = qty * price;
        document.getElementById('totalPrice').value = total;
        document.getElementById('totalPriceDisplay').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }
    
    function selectPayment(method) {
        // Reset semua radio
        document.getElementById('payment_bca').checked = false;
        document.getElementById('payment_cash').checked = false;
        
        if (method === 'bca') {
            document.getElementById('payment_bca').checked = true;
            // Tampilkan modal informasi BCA
            var myModal = new bootstrap.Modal(document.getElementById('bankInfoModal'));
            myModal.show();
        } else if (method === 'cash') {
            document.getElementById('payment_cash').checked = true;
        }
    }
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Nomor rekening berhasil disalin!');
        });
    }
    
    // Validasi form sebelum submit
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        let paymentSelected = document.querySelector('input[name="payment_method"]:checked');
        if (!paymentSelected) {
            e.preventDefault();
            alert('Silakan pilih metode pembayaran terlebih dahulu!');
        }
    });
</script>
@endsection
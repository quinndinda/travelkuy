@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')
<div class="container">
    <h1 class="mb-4">Riwayat Pemesanan</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @php
        use App\Models\Booking;
        $bookings = Booking::with(['details.flight'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
    @endphp
    
    @if($bookings->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Anda belum memiliki pemesanan.
            <a href="{{ route('flights.index') }}" class="alert-link">Pesan tiket sekarang</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID Booking</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Total Harga</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                        <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($booking->metode_pembayaran == 'transfer')
                                <span class="badge bg-info">Transfer Bank</span>
                            @else
                                <span class="badge bg-warning">Tunai</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->status == 'tertunda')
                                <span class="badge bg-warning">Tertunda</span>
                            @elseif($booking->status == 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif($booking->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($booking->status == 'batal')
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('user.bookings.detail', $booking) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            
                            @if($booking->status == 'tertunda')
                                <a href="{{ route('user.bookings.payment', $booking) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-credit-card"></i> Bayar
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
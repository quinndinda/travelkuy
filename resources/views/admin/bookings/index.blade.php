@extends('layouts.app')

@section('title', 'Kelola Pemesanan')

@section('content')
<style>
    .table-container {
        background: linear-gradient(135deg, #ffffff, #f8fbff);
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(52, 152, 219, 0.15);
        padding: 25px;
    }
    
    .table-custom {
        border-radius: 20px;
        overflow: hidden;
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #a8d8ff, #cce7ff);
    }
    
    .table-custom th {
        color: #2c3e50;
        font-weight: bold;
        border: none;
    }
    
    .badge-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-pending {
        background: linear-gradient(135deg, #ffd700, #ffed4a);
        color: #856404;
    }
    
    .badge-paid {
        background: linear-gradient(135deg, #3498db, #5dade2);
        color: white;
    }
    
    .badge-completed {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
    }
    
    .badge-cancelled {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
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
    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="color: #2c3e50;">
                <i class="fas fa-ticket-alt"></i> Kelola Pemesanan
            </h2>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif
        
        @if(isset($bookings) && $bookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Booking</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td><span class="fw-bold">{{ $booking->booking_code ?? '-' }}</span></td>
                            <td>{{ $booking->user->name ?? '-' }}</td>
                            <td>{{ $booking->user->email ?? '-' }}</td>
                            <td>Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $statusClass = 'badge-pending';
                                    if($booking->status == 'paid') $statusClass = 'badge-paid';
                                    elseif($booking->status == 'completed') $statusClass = 'badge-completed';
                                    elseif($booking->status == 'cancelled') $statusClass = 'badge-cancelled';
                                @endphp
                                <span class="badge-status {{ $statusClass }}">
                                    {{ ucfirst($booking->status ?? 'pending') }}
                                </span>
                            </td>
                            <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.bookings.detail', $booking->id) }}" class="btn btn-sm btn-info rounded-3">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                             </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-ticket-alt"></i>
                <h4 class="mt-3">Belum ada pemesanan</h4>
                <p class="text-muted">Belum ada customer yang melakukan pemesanan tiket.</p>
            </div>
        @endif
    </div>
</div>
@endsection
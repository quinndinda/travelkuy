@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Manajemen Pesanan</h2>
        <a href="{{ route('admin.report.pdf') }}" class="btn btn-primary">🖨️ Cetak Laporan PDF</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="bg-travelkuy">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td>{{ strtoupper($booking->metode_pembayaran) }}</td>
                        <td>
                            <span class="badge 
                                @if($booking->status == 'tertunda') bg-warning
                                @elseif($booking->status == 'dalam proses') bg-info
                                @else bg-success
                                @endif">
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.bookings.detail', $booking) }}" class="btn btn-sm btn-outline-secondary mb-1">Detail</a>
                            <form method="POST" action="{{ route('admin.booking.update-status', $booking) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="tertunda" {{ $booking->status == 'tertunda' ? 'selected' : '' }}>⏳ Tertunda</option>
                                    <option value="dalam proses" {{ $booking->status == 'dalam proses' ? 'selected' : '' }}>🔄 Dalam Proses</option>
                                    <option value="selesai" {{ $booking->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
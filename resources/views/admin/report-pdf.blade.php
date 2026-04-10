<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #ADD8E6; margin-bottom: 5px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #ADD8E6; color: #333; }
        .total-row { font-weight: bold; background-color: #f5f5f5; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>✈️ Travelkuy</h1>
        <p>Laporan Penjualan Tiket Pesawat</p>
        <p>Dicetak: {{ $date }}</p>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> {{ $periode['start'] }} - {{ $periode['end'] }}</p>
        <p><strong>Total Pesanan Selesai:</strong> {{ $total_orders }} pesanan</p>
        <p><strong>Total Pendapatan:</strong> Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Metode Bayar</th>
                <th>Detail Tiket</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>#{{ $booking->id }}</td>
                <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ strtoupper($booking->metode_pembayaran) }}</td>
                <td>
                    @foreach($booking->details as $detail)
                        {{ $detail->flight->nama_pesawat }} ({{ $detail->qty }}x) @if(!$loop->last)<br>@endif
                    @endforeach
                </td>
                <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @if($bookings->isEmpty())
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data penjualan pada periode ini.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem Travelkuy.</p>
    </div>
</body>
</html>
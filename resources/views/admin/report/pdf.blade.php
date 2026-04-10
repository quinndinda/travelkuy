<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        .header h1 {
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-card {
            display: table-cell;
            width: 25%;
            background: #f2f2f2;
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #3498db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
            padding: 8px;
            text-align: left;
        }
        td {
            padding: 6px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Travelkuy</h1>
        <p>Laporan Pemesanan Tiket Pesawat</p>
        <p>Tanggal: {{ $date }}</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-value">{{ $totalDestinasi }}</div>
            <div>Destinasi</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $totalFlights }}</div>
            <div>Penerbangan</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $totalBookings }}</div>
            <div>Pemesanan</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div>Pendapatan</div>
        </div>
    </div>

    <h4>Daftar Pemesanan Terbaru</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Customer</th>
                <th>Rute</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentBookings as $index => $booking)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $booking->booking_code ?? '-' }}</td>
                <td>{{ $booking->user->name ?? '-' }}</td>
                <td>{{ $booking->flight->rute_asal ?? '-' }} → {{ $booking->flight->rute_tujuan ?? '-' }}</td>
                <td>Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}</td>
                <td>{{ ucfirst($booking->payment_status ?? 'pending') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak oleh: Admin Travelkuy | {{ date('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
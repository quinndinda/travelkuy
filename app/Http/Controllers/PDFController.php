<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\Destinasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PDFController extends Controller
{
    // Generate laporan report
    public function generateReport(Request $request)
    {
        try {
            // Ambil data
            $totalBookings = Booking::count();
            $totalFlights = Flight::count();
            $totalDestinasi = Destinasi::count();
            $totalRevenue = Booking::where('status', 'completed')->sum('total_price');
            
            $recentBookings = Booking::with('user', 'flight')
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
            
            $data = [
                'title' => 'Laporan Travelkuy',
                'date' => now()->format('d F Y H:i'),
                'totalBookings' => $totalBookings,
                'totalFlights' => $totalFlights,
                'totalDestinasi' => $totalDestinasi,
                'totalRevenue' => $totalRevenue,
                'recentBookings' => $recentBookings,
            ];
            
            // Load view ke PDF
            $pdf = Pdf::loadView('admin.report.pdf', $data);
            
            // Download file
            return $pdf->download('laporan_travelkuy_' . date('Y-m-d') . '.pdf');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal generate PDF: ' . $e->getMessage());
        }
    }
}
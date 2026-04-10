<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== ROUTE PUBLIK (Tanpa Login) ====================
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Daftar tiket dan detail (publik)
Route::get('/flights', [FlightController::class, 'index'])->name('flights.index');
Route::get('/flights/{flight}', [FlightController::class, 'show'])->name('flights.show');

// ==================== ROUTE AUTHENTIKASI (GUEST) ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== ROUTE PEMBELI (Role: pembeli/user) ====================
Route::middleware(['auth', 'role:pembeli'])->prefix('user')->name('user.')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');  // <-- DITAMBAHKAN
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Payment (keranjang)
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::post('/add/{flight}', [PaymentController::class, 'add'])->name('add');
        Route::delete('/remove/{payment}', [PaymentController::class, 'remove'])->name('remove');
        Route::put('/update/{payment}', [PaymentController::class, 'update'])->name('update');
        Route::get('/count', [PaymentController::class, 'count'])->name('count');
        Route::post('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
    });

    // Riwayat pemesanan
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [BookingController::class, 'history'])->name('history');
        Route::get('/{booking}', [BookingController::class, 'detail'])->name('detail');
        Route::get('/{booking}/payment', [BookingController::class, 'payment'])->name('payment');
        Route::post('/{booking}/confirm-payment', [BookingController::class, 'confirmPayment'])->name('confirmPayment');
    });
});

// ==================== ROUTE ADMIN (Role: admin) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // ========== MANAJEMEN DESTINASI (POPULER) ==========
    Route::prefix('destinasi')->name('destinasi.')->group(function () {
        Route::get('/', [AdminController::class, 'destinasiIndex'])->name('index');
        Route::get('/create', [AdminController::class, 'destinasiCreate'])->name('create');
        Route::post('/', [AdminController::class, 'destinasiStore'])->name('store');
        Route::get('/{id}/edit', [AdminController::class, 'destinasiEdit'])->name('edit');
        Route::put('/{id}', [AdminController::class, 'destinasiUpdate'])->name('update');
        Route::delete('/{id}', [AdminController::class, 'destinasiDestroy'])->name('destroy');
    });

    // ========== MANAJEMEN TIKET (FLIGHTS) ==========
    Route::get('/flights', [FlightController::class, 'adminIndex'])->name('flights.admin');
    Route::resource('flights', FlightController::class)->except(['index', 'show']);

    // ========== MANAJEMEN BOOKING/PESANAN ==========
    Route::prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', [AdminController::class, 'bookings'])->name('index');
        Route::get('/{booking}', [AdminController::class, 'bookingDetail'])->name('detail');
        Route::patch('/{booking}/status', [AdminController::class, 'updateStatus'])->name('update-status');
    });

    // ========== LAPORAN PDF ==========
    Route::get('/report/pdf', [PDFController::class, 'generateReport'])->name('report.pdf');
});
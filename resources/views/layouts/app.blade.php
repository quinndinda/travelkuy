<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Travelkuy - @yield('title', 'Pemesanan Tiket Pesawat')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* TIDAK ADA BORDER / GARIS SAMA SEKALI */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f8ff 0%, #e8f4fd 100%);
            border: none !important;
            outline: none !important;
        }
        
        /* Navbar styling */
        .navbar {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none !important;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .nav-link {
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
            color: #ffd700 !important;
        }
        
        /* Dropdown menu styling */
        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 10px;
        }
        
        .dropdown-item {
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #d4eaff, #a8d8ff);
            transform: translateX(5px);
        }
        
        /* Footer styling */
        .main-footer {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            margin-top: auto;
            border: none !important;
        }
        
        /* Agar footer selalu di bawah */
        html, body {
            height: 100%;
            border: none !important;
        }
        
        .wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content {
            flex: 1;
        }
        
        /* Hilangkan border dari semua elemen */
        div, section, header, footer, main {
            border: none !important;
        }
        
        /* Badge untuk role */
        .role-badge {
            background-color: rgba(255,255,255,0.2);
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            margin-left: 8px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-plane"></i> Travelkuy
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <!-- MENU KHUSUS ADMIN -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-chart-line"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.destinasi.index') }}">
                                        <i class="fas fa-map-marked-alt"></i> Kelola Destinasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.flights.admin') }}">
                                        <i class="fas fa-plane"></i> Kelola Tiket
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.bookings.index') }}">
                                        <i class="fas fa-ticket-alt"></i> Pemesanan
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.report.pdf') }}">
                                        <i class="fas fa-file-pdf"></i> Laporan
                                    </a>
                                </li>
                            @else
                                <!-- MENU UNTUK USER BIASA (pembeli) -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/') }}">
                                        <i class="fas fa-home"></i> Beranda
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('flights.index') }}">
                                        <i class="fas fa-ticket-alt"></i> Pesan Tiket
                                    </a>
                                </li>
                                <!-- NAVIGASI RIWAYAT PEMESANAN -->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('user.bookings.history') }}">
                                        <i class="fas fa-history"></i> Riwayat Pemesanan
                                    </a>
                                </li>
                            @endif
                            
                            <!-- Dropdown Profile untuk user yang login -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                    @if(Auth::user()->role === 'admin')
                                        <span class="role-badge">
                                            <i class="fas fa-shield-alt"></i> Admin
                                        </span>
                                    @else
                                        <span class="role-badge">
                                            <i class="fas fa-user"></i> User
                                        </span>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->role !== 'admin')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user.profile') }}">
                                            <i class="fas fa-id-card"></i> Profil Saya
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user.bookings.history') }}">
                                            <i class="fas fa-history"></i> Riwayat Pemesanan
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    @endif
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-sign-out-alt"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <!-- Menu untuk user yang BELUM login -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">
                                    <i class="fas fa-home"></i> Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('flights.index') }}">
                                    <i class="fas fa-ticket-alt"></i> Pesan Tiket
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="fas fa-key"></i> Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus"></i> Daftar
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="content">
            @yield('content')
        </div>
        
        <!-- Footer -->
        <footer class="main-footer py-4">
            <div class="container text-center">
                <div class="mb-2">
                    <i class="fas fa-plane-departure"></i>
                    <i class="fas fa-heart mx-2" style="color: #ff6b6b;"></i>
                    <i class="fas fa-plane-arrival"></i>
                </div>
                <p class="mb-0">&copy; {{ date('Y') }} Travelkuy. All rights reserved.</p>
                <small>Nikmati perjalananmu dengan kebahagiaan ✨</small>
            </div>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
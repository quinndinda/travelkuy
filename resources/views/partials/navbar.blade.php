<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Booking Tiket Pesawat</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('flights.index') }}">Cari Tiket</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('user.payment.index') }}">
                        Payment
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="payment-badge">
                            {{ $paymentCount ?? 0 }}
                        </span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('user.bookings.index') }}">Booking Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@auth
<script>
// Update payment badge secara real-time
function updatePaymentBadge() {
    fetch('{{ route("user.payment.count") }}')
        .then(response => response.json())
        .then(data => {
            const badge = document.getElementById('payment-badge');
            if (badge) {
                badge.textContent = data.count;
                if (data.count === 0) {
                    badge.style.display = 'none';
                } else {
                    badge.style.display = 'inline-block';
                }
            }
        });
}

// Update setiap 30 detik
setInterval(updatePaymentBadge, 30000);
// Update saat halaman dimuat
document.addEventListener('DOMContentLoaded', updatePaymentBadge);
</script>
@endauth
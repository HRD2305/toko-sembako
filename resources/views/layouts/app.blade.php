<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Sembako')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { background-color: #f4f7f6; font-family: 'Plus Jakarta Sans', sans-serif; color: #333; }
        .navbar-custom { background-color: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: #198754 !important; font-size: 1.5rem; text-decoration: none; }
        .custom-nav-link { color: #555; font-weight: 600; padding: 0.5rem 1rem; border-radius: 8px; transition: all 0.2s ease; text-decoration: none; display: flex; align-items: center; gap: 6px; position: relative; }
        .custom-nav-link:hover { color: #198754; background-color: rgba(25, 135, 84, 0.05); }
        .active-menu { color: #198754; background-color: rgba(25, 135, 84, 0.1); }
        .cart-badge { position: absolute; top: 2px; right: -2px; font-size: 0.65rem; padding: 2px 5px; border-radius: 50%; border: 2px solid white; }
        .btn-pill { border-radius: 50px; padding: 0.6rem 1.5rem; font-weight: 700; transition: all 0.2s ease; }
    </style>
</head>
<body>
    <nav class="navbar sticky-top navbar-custom shadow-sm py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <a class="navbar-brand mb-0" href="{{ route('home') }}"><i class="bi bi-shop"></i> Toko Sembako</a>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="custom-nav-link {{ request()->routeIs('home') ? 'active-menu' : '' }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                    
                    {{-- MENU UNTUK PEMBELI (Hanya muncul jika belum login) --}}
                    @guest
                    <a href="{{ route('track.index') }}" class="custom-nav-link {{ request()->routeIs('track.*') ? 'active-menu' : '' }}">
                        <i class="bi bi-geo-alt"></i> Lacak Pesanan
                    </a>

                    <a href="{{ route('cart.index') }}" class="custom-nav-link {{ request()->routeIs('cart.*') ? 'active-menu' : '' }}">
                        <i class="bi bi-cart3"></i> Keranjang
                        @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
                        @if($cartCount > 0)
                            <span class="badge bg-warning text-dark cart-badge shadow-sm">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @endguest

                    {{-- MENU KHUSUS ADMIN (Hanya muncul jika sudah login) --}}
                    @auth
                    <a href="{{ route('admin.dashboard') }}" class="custom-nav-link {{ request()->routeIs('admin.dashboard') ? 'active-menu' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard Admin
                    </a>
                    @endauth
                </div>
            </div>

            <div class="ms-auto">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-light shadow-sm border btn-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle text-success fs-5"></i> <span>{{ Auth::user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 rounded-3">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-bold py-2">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-success btn-pill shadow-sm" href="{{ route('login') }}"><i class="bi bi-shield-lock"></i> Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        @if(session('success')) <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div> @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
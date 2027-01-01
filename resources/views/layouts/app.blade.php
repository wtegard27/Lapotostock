<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LaptoStock') - LaptoStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #0d254c;
            color: #ffffff;
            transition: all 0.3s;
        }
        .sidebar .brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            margin: 0.15rem 0.75rem;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.45);
            padding: 1rem 1.5rem 0.35rem;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e9f2;
            padding: 0.85rem 1.5rem;
        }
        .card-stat {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(13, 37, 76, 0.06);
        }
        .text-navy {
            color: #0d254c;
        }
        .bg-navy {
            background-color: #0d254c;
        }
        .btn-navy {
            background-color: #0d254c;
            border-color: #0d254c;
            color: #ffffff;
        }
        .btn-navy:hover {
            background-color: #163a70;
            border-color: #163a70;
            color: #ffffff;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: -250px;
                top: 0;
                z-index: 1050;
            }
            .sidebar.show {
                left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.45);
                z-index: 1040;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="d-flex">
    <!-- Overlay Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <nav class="sidebar flex-shrink-0" id="sidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-laptop fs-4"></i>
                <span class="fw-bold fs-5">LaptoStock</span>
            </div>
            <button class="btn btn-sm text-white d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <ul class="nav flex-column mt-2 pb-4">
            @php $role = auth()->user()->role; @endphp

            <li class="sidebar-heading">Menu {{ ucfirst($role) }}</li>

            @if ($role === 'owner')
                <li class="nav-item">
                    <a href="{{ route('owner.dashboard') }}" class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item"><a href="{{ route('laptops.index') }}" class="nav-link {{ request()->routeIs('laptops.*') ? 'active' : '' }}">
    <i class="bi bi-laptop"></i> Data Laptop
</a></li>
                <li class="nav-item">
    <a href="{{ route('mereks.index') }}" class="nav-link {{ request()->routeIs('mereks.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Data Merek
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('stoks.index') }}" class="nav-link {{ request()->routeIs('stoks.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Manajemen Stok
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('transaksis.index') }}" class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i> Transaksi
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('karyawans.index') }}" class="nav-link {{ request()->routeIs('karyawans.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Manajemen Karyawan
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('rekomendasi.index') }}" class="nav-link {{ request()->routeIs('rekomendasi.*') ? 'active' : '' }}">
        <i class="bi bi-sliders"></i> Kriteria & SAW
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan Penjualan
    </a>
</li>
            @elseif ($role === 'karyawan')
    <li class="nav-item">
        <a href="{{ route('karyawan.dashboard') }}" class="nav-link {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('laptops.index') }}" class="nav-link {{ request()->routeIs('laptops.*') ? 'active' : '' }}">
            <i class="bi bi-laptop"></i> Data Laptop
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('stoks.index') }}" class="nav-link {{ request()->routeIs('stoks.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Manajemen Stok
        </a>
    </li>
    <li class="nav-item">
    <a href="{{ route('transaksis.index') }}" class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}">
        <i class="bi bi-cart-check"></i> Transaksi Penjualan
    </a>
</li>
    <li class="nav-item">
    <a href="{{ route('bookings.manage') }}" class="nav-link {{ request()->routeIs('bookings.manage') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Booking Pelanggan
    </a>
</li>
    <li class="nav-item">
    <a href="{{ route('transaksis.index') }}" class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat Transaksi
    </a>
</li>
            @else
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
    <a href="{{ route('katalog.index') }}" class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Katalog Laptop
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('rekomendasi.index') }}" class="nav-link {{ request()->routeIs('rekomendasi.*') ? 'active' : '' }}">
        <i class="bi bi-stars"></i> Rekomendasi SAW
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('katalog.compare') }}" class="nav-link {{ request()->routeIs('katalog.compare') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i> Bandingkan Laptop
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('favorit.index') }}" class="nav-link {{ request()->routeIs('favorit.*') ? 'active' : '' }}">
        <i class="bi bi-heart"></i> Favorit
    </a>
</li>
                <li class="nav-item">
    <a href="{{ route('bookings.user') }}" class="nav-link {{ request()->routeIs('bookings.user') ? 'active' : '' }}">
        <i class="bi bi-calendar-event"></i> Booking Saya
    </a>
</li>
            @endif

            <li class="sidebar-heading mt-3">Akun</li>
            <li class="nav-item px-3 mt-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Konten Utama -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <!-- Topbar -->
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-navy">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-navy text-uppercase">{{ auth()->user()->role }}</span>
                <span class="small fw-semibold text-muted d-none sm-inline d-sm-inline">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <!-- Isi Halaman -->
        <main class="p-3 p-md-4 flex-grow-1">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>
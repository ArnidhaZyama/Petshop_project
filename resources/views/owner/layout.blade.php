<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Laporan Penjualan') | Petshop Owner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}?v=4">
    <style>
        html { scroll-behavior: smooth; }
    </style>
    @stack('styles')
</head>

<body>
    <div class="admin-shell">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="adminSidebar">
            <a href="{{ route('owner.dashboard') }}" class="brand">
                <span class="brand-mark">🐾</span>
                <span class="brand-copy">
                    <strong>Petshop</strong>
                    <small>OWNER</small>
                </span>
            </a>

            <div class="sidebar-label">MENU OWNER</div>
            <nav class="side-nav">
                <a href="{{ route('owner.dashboard') }}"
                    class="side-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <span class="side-icon">▦</span>
                    <span>Laporan Penjualan</span>
                </a>
                <a href="{{ route('owner.staff.index') }}"
                    class="side-link {{ request()->routeIs('owner.staff.*') ? 'active' : '' }}">
                    <span class="side-icon">◎</span>
                    <span>Akun Staf</span>
                </a>
                <a href="{{ route('owner.customers.index') }}"
                    class="side-link {{ request()->routeIs('owner.customers.*') ? 'active' : '' }}">
                    <span class="side-icon">◉</span>
                    <span>Data Pelanggan</span>
                </a>
            </nav>

            <div class="sidebar-label">BAGIAN LAPORAN</div>
            <nav class="side-nav">
                <a href="{{ route('owner.dashboard', request()->only('tahun', 'bulan')) }}#grafik" class="side-link">
                    <span class="side-icon">◔</span>
                    <span>Grafik Penjualan</span>
                </a>

                <a href="{{ route('owner.dashboard', request()->only('tahun', 'bulan')) }}#penjualan-bulanan" class="side-link">
                    <span class="side-icon">▤</span>
                    <span>Penjualan per Bulan</span>
                </a>

                <a href="{{ route('owner.dashboard', request()->only('tahun', 'bulan')) }}#produk-terlaris" class="side-link">
                    <span class="side-icon">★</span>
                    <span>Produk Terlaris</span>
                </a>

                <a href="{{ route('owner.dashboard', request()->only('tahun', 'bulan')) }}#rincian-transaksi" class="side-link">
                    <span class="side-icon">☰</span>
                    <span>Rincian Transaksi</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="side-link logout-link">
                        <span class="side-icon">↪</span><span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-panel">
            <header class="topbar">
                <button type="button" class="mobile-menu" id="mobileMenu" aria-label="Buka menu">☰</button>
                <div class="breadcrumb">
                    <span>Petshop</span><span class="crumb-separator">/</span>
                    <strong>@yield('judul', 'Laporan Penjualan')</strong>
                </div>
                <div class="topbar-right">
                    <div class="admin-greeting">
                        <span class="admin-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'O', 0, 1)) }}</span>
                        <span class="admin-user">
                            <strong>{{ Auth::user()->name ?? 'Owner' }}</strong>
                            <small>Owner</small>
                        </span>
                    </div>
                </div>
            </header>

            <main class="page-content">
                @if (session('success'))
                    <div class="alert alert-success"><span>✓</span>{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error"><span>!</span>{{ session('error') }}</div>
                @endif
                @yield('konten')
            </main>

            <footer class="admin-footer">
                <span>© {{ date('Y') }} Petshop Owner</span>
                <span>Pantau perkembangan toko 🐾</span>
            </footer>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const menuButton = document.getElementById('mobileMenu');

        function toggleSidebar() {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('show');
        }

        menuButton?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);
    </script>
    @stack('scripts')
</body>

</html>
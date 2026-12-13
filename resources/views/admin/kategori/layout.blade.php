<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') | Petshop Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
   <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}?v=4">
    @stack('styles')
</head>

<body>
    <div class="admin-shell">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="adminSidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <span class="brand-mark">🐾</span>
                <span class="brand-copy">
                    <strong>Petshop</strong>
                    <small>ADMIN PANEL</small>
                </span>
            </a>

            <div class="sidebar-label">MENU UTAMA</div>
            <nav class="side-nav">
                <a href="{{ route('admin.dashboard') }}"
                    class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="side-icon">▦</span><span>Dashboard</span>
                </a>
            </nav>
            <div class="sidebar-label">MANAJEMEN TRANSAKSI</div>

            <nav class="side-nav">

                <a href="{{ route('admin.pesanan.index') }}"
                    class="side-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                    <span class="side-icon">▤</span>
                    <span>Manajemen Pesanan</span>
                </a>

                <a href="{{ route('admin.pembayaran.index') }}"
                    class="side-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <span class="side-icon">💳</span>
                    <span>Verifikasi Pembayaran</span>
                </a>

            </nav>
            <div class="sidebar-label">MANAJEMEN PRODUK</div>
            <nav class="side-nav">
                <a href="{{ route('admin.produk.index') }}"
                    class="side-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    <span class="side-icon">▣</span><span>Produk</span>
                </a>
                <a href="{{ route('admin.kategori.index') }}"
                    class="side-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <span class="side-icon">◇</span><span>Kategori</span>
                </a>
                <a href="{{ route('admin.batch.index') }}"
                    class="side-link {{ request()->routeIs('admin.batch.*') ? 'active' : '' }}">
                    <span class="side-icon">▤</span><span>Persediaan</span>
                </a>
                <a href="{{ route('admin.kedaluwarsa.index') }}"
                    class="side-link {{ request()->routeIs('admin.kedaluwarsa.*') ? 'active' : '' }}">
                    <span class="side-icon">◷</span><span>Kedaluwarsa</span>
                </a>
                <a href="{{ route('admin.ulasan.index') }}"
                    class="side-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                    <span class="side-icon">★</span><span>Ulasan</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-help">
                    <span class="help-emoji">🐶</span>
                    <strong>Kelola Petshop</strong>
                    <small>Pastikan produk dan persediaan selalu terpantau.</small>
                </div>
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
                    <strong>@yield('judul', 'Dashboard')</strong>
                </div>
                <div class="topbar-right">
                    <div class="admin-greeting">
                        <span class="admin-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="admin-user">
                            <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                            <small>Administrator</small>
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
                <span>© {{ date('Y') }} Petshop Admin</span>
                <span>Dibuat untuk pengelolaan Petshop 🐾</span>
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

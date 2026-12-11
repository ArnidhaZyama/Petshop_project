<nav class="customer-navbar">
    <div class="navbar-container">

        {{-- LOGO --}}
        <a href="{{ route('customer.beranda') }}" class="brand">
            <span class="brand-icon">🐾</span>
            <span>Petshop<span class="brand-dot">.</span></span>
        </a>


        {{-- MENU NAVIGASI --}}
        <div class="navbar-menu">

            <a href="{{ route('customer.beranda') }}">
                Beranda
            </a>

            <a href="{{ route('customer.produk.index') }}">
                Belanja
            </a>

            <a href="{{ route('customer.tentang') }}">
                Tentang Kami
            </a>

            @auth
                @if (Auth::user()->role === 'customer')
                    <a href="{{ route('customer.pesanan.index') }}">
                        Pesanan
                    </a>
                @endif
            @endauth

        </div>

        {{-- AKSI NAVBAR --}}
        <div class="navbar-actions">

            {{-- PENCARIAN --}}
            <form action="{{ route('customer.produk.index') }}" method="GET" class="navbar-search">

                <button type="submit">⌕</button>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk...">
            </form>

            @auth
                @if (Auth::user()->role === 'customer')
                    {{-- KERANJANG --}}
                    <a href="{{ route('customer.keranjang.index') }}" class="navbar-icon">
                        🛒
                    </a>


                    {{-- NOTIFIKASI --}}
                    @php
                        $user = Auth::user();

                        $jumlahNotifikasi = $user->unreadNotifications()->count();

                        $notifikasiTerbaru = $user->notifications()->latest()->take(5)->get();
                    @endphp

                    <details class="notifikasi-dropdown">

                        <summary class="navbar-icon notifikasi-trigger" title="Notifikasi">
                            🔔

                            @if ($jumlahNotifikasi > 0)
                                <span class="notifikasi-badge">
                                    {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                                </span>
                            @endif
                        </summary>

                        <div class="notifikasi-panel">

                            <div class="notifikasi-panel-header">
                                <h3>Notifikasi</h3>
                                <span>{{ $jumlahNotifikasi }} belum dibaca</span>
                            </div>

                            <div class="notifikasi-panel-list">

                                @forelse ($notifikasiTerbaru as $notification)
                                    <div
                                        class="notifikasi-preview {{ $notification->read_at ? 'dibaca' : 'belum-dibaca' }}">

                                        <div class="notifikasi-preview-icon">
                                            🔔
                                        </div>

                                        <div class="notifikasi-preview-content">

                                            <h4>
                                                {{ $notification->data['judul'] ?? 'Notifikasi Petshop' }}
                                            </h4>

                                            <p>
                                                {{ $notification->data['pesan'] ?? '' }}
                                            </p>

                                            <small>
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>

                                        </div>

                                        <div>

                                            @if (!$notification->read_at)
                                                <form action="{{ route('customer.notifikasi.baca', $notification->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <button type="submit" class="notifikasi-lihat">
                                                        Lihat
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ $notification->data['url'] ?? route('customer.notifikasi.index') }}"
                                                    class="notifikasi-lihat">
                                                    Lihat
                                                </a>
                                            @endif

                                        </div>

                                    </div>

                                @empty

                                    <div class="notifikasi-empty">
                                        <span>🔔</span>
                                        <p>Belum ada notifikasi.</p>
                                    </div>
                                @endforelse

                            </div>

                            <a href="{{ route('customer.notifikasi.index') }}" class="notifikasi-semua">
                                Lihat Semua Notifikasi
                            </a>

                        </div>

                    </details>


                    {{-- AKUN CUSTOMER --}}
                    <div class="navbar-account">

                        <button type="button" class="account-button">
                            <span class="account-avatar">👤</span>

                            <span class="account-name">
                                {{ Auth::user()->name }}
                            </span>

                            <span>⌄</span>
                        </button>

                        <div class="account-dropdown">

                            <a href="{{ route('customer.alamat.index') }}">
                                Alamat Saya
                            </a>

                            <a href="{{ route('customer.pesanan.index') }}">
                                Pesanan Saya
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">Logout</button>
                            </form>

                        </div>
                    </div>
                @endif
            @endauth

            {{-- TAMPILAN GUEST --}}
            @guest

                <a href="{{ route('login') }}" class="login-button">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="register-button">
                    Daftar
                </a>

            @endguest

        </div>


        {{-- TOMBOL MOBILE --}}
        <button class="mobile-menu-button" type="button"
            onclick="document.querySelector('.navbar-menu').classList.toggle('show')">
            ☰
        </button>

    </div>
</nav>

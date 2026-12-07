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

            <a href="{{ route('customer.pesanan.index') }}">
                Pesanan
            </a>
        </div>

        {{-- PENCARIAN DAN AKUN --}}
        <div class="navbar-actions">

            <form action="{{ route('customer.produk.index') }}" method="GET" class="navbar-search">
                <button type="submit" aria-label="Cari produk">⌕</button>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk...">
            </form>

            <a href="{{ route('customer.keranjang.index') }}" class="navbar-icon" title="Keranjang">
                🛒
            </a>


            @php
                $jumlahNotifikasi = Auth::user()->unreadNotifications()->count();

                $notifikasiTerbaru = Auth::user()->notifications()->latest()->take(5)->get();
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
                        @forelse($notifikasiTerbaru as $notification)
                            <div class="notifikasi-preview {{ $notification->read_at ? 'dibaca' : 'belum-dibaca' }}">

                                <div class="notifikasi-preview-icon">🔔</div>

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

        </div>

        {{-- TOMBOL MOBILE --}}
        <button class="mobile-menu-button" type="button"
            onclick="document.querySelector('.navbar-menu').classList.toggle('show')">
            ☰
        </button>

    </div>
</nav>

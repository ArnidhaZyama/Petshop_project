@extends('admin.kategori.layout')

@section('judul', 'Dashboard')

@section('konten')
    <section class="welcome-banner">
        <div class="welcome-copy">
            <span class="eyebrow">PETSHOP ADMIN OVERVIEW</span>
            <h1>Halo, {{ Auth::user()->name }}! 👋</h1>
            <p>Selamat datang kembali. Berikut ringkasan aktivitas toko Petshop kamu.</p>
        </div>
        <div class="welcome-art" aria-hidden="true">
            <span class="art-spark spark-one">✦</span>
            <span class="art-spark spark-two">✦</span>
            <span class="pet-illustration">🐕</span>
            <span class="art-circle"></span>
        </div>
    </section>

    <div class="section-heading">
        <div>
            <h2>Ringkasan Toko</h2>
            <p>Informasi utama aktivitas Petshop.</p>
        </div>
        <span class="date-chip">📅 {{ now()->translatedFormat('d F Y') }}</span>
    </div>

    <section class="stats-grid">
        <article class="stat-card stat-orange">
            <div class="stat-top"><span class="stat-icon">▣</span><span class="stat-caption">Data produk</span></div>
            <div class="stat-number">{{ number_format($jumlahProduk, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Total produk terdaftar</span><a href="{{ route('admin.produk.index') }}">Lihat
                    →</a></div>
        </article>
        <article class="stat-card stat-peach">
            <div class="stat-top"><span class="stat-icon">◇</span><span class="stat-caption">Kategori</span></div>
            <div class="stat-number">{{ number_format($jumlahKategori, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Kategori produk</span><a href="{{ route('admin.kategori.index') }}">Lihat →</a>
            </div>
        </article>
        <article class="stat-card stat-yellow">
            <div class="stat-top">
                <span class="stat-icon">🛍</span>
                <span class="stat-caption">Pesanan</span>
            </div>

            <div class="stat-number">
                {{ number_format($jumlahPesanan, 0, ',', '.') }}
            </div>

            <div class="stat-bottom">
                <span>Seluruh pesanan masuk</span>

                <a href="{{ route('admin.pesanan.index') }}">
                    Lihat →
                </a>
            </div>
        </article>
        <article class="stat-card stat-lilac">
            <div class="stat-top"><span class="stat-icon">♙</span><span class="stat-caption">Pelanggan</span></div>
            <div class="stat-number">{{ number_format($jumlahPelanggan, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Akun pelanggan</span><span class="stat-note">Terdaftar</span></div>
        </article>
    </section>
    <div class="filter-grafik">
        <form action="{{ route('admin.dashboard') }}" method="GET">
            <label for="tahun">Tampilkan Data Tahun:</label>

            <select name="tahun" id="tahun" onchange="this.form.submit()">
                @foreach ($daftarTahun as $itemTahun)
                    <option value="{{ $itemTahun }}" {{ $tahun == $itemTahun ? 'selected' : '' }}>
                        {{ $itemTahun }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="wadah-grafik">
        <div class="kartu-grafik">
            <h3>Penjualan Bulanan</h3>
            <p>Total nilai pesanan setiap bulan</p>

            <div class="area-grafik">
                <canvas id="grafikPenjualan"></canvas>
            </div>
        </div>

        <div class="kartu-grafik">
            <h3>Statistik Pesanan</h3>
            <p>Jumlah pesanan setiap bulan</p>

            <div class="area-grafik">
                <canvas id="grafikPesanan"></canvas>
            </div>
        </div>
    </div>
    <section class="dashboard-grid">
        <div class="panel orders-panel">
            <div class="panel-heading">
                <div>
                    <h2>Pesanan Terbaru</h2>
                    <p>Pesanan yang terakhir dibuat pelanggan.</p>
                </div>
                <span class="panel-icon">🧾</span>
            </div>
            <div class="table-wrap">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Penerima</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $pesanan)
                            @php
                                $status = strtolower($pesanan->status ?? 'pending');
                                $statusClass = match ($status) {
                                    'completed', 'complete', 'selesai', 'delivered' => 'status-green',
                                    'processing', 'diproses', 'shipped', 'dikirim' => 'status-blue',
                                    'cancelled', 'canceled', 'dibatalkan' => 'status-red',
                                    default => 'status-orange',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $pesanan->order_number }}</strong></td>
                                <td>{{ $pesanan->recipient_name }}</td>
                                <td>{{ $pesanan->created_at?->format('d/m/Y') }}</td>
                                <td class="price-cell">Rp{{ number_format($pesanan->total_price, 0, ',', '.') }}</td>
                                <td><span class="status-pill {{ $statusClass }}">{{ ucfirst($pesanan->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">Belum ada pesanan yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="side-summary">
            <div class="panel value-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Nilai Pesanan</h2>
                        <p>Akumulasi nilai seluruh pesanan.</p>
                    </div><span class="panel-icon">💰</span>
                </div>
                <div class="value-number">Rp{{ number_format($nilaiPesanan, 0, ',', '.') }}</div>
                <small class="muted-note">Bukan hanya transaksi yang sudah lunas.</small>
            </div>

            <div class="panel alert-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Perlu Perhatian</h2>
                        <p>Pantau kondisi persediaan.</p>
                    </div><span class="panel-icon">🔔</span>
                </div>
                <a href="{{ route('admin.batch.index') }}" class="attention-row">
                    <span class="attention-icon orange-soft">▤</span>
                    <span><strong>{{ $jumlahStokMenipis }} produk</strong><small>Stok 5 atau kurang</small></span><span
                        class="row-arrow">→</span>
                </a>
                <a href="{{ route('admin.kedaluwarsa.index') }}" class="attention-row">
                    <span class="attention-icon yellow-soft">◷</span>
                    <span><strong>{{ $jumlahSegeraKedaluwarsa }} persediaan</strong><small>Kedaluwarsa dalam 30
                            hari</small></span><span class="row-arrow">→</span>
                </a>
            </div>
        </aside>
    </section>

    <section class="panel low-stock-panel">
        <div class="panel-heading">
            <div>
                <h2>Produk dengan Stok Menipis</h2>
                <p>Produk yang memiliki stok 5 atau kurang.</p>
            </div>
            <a href="{{ route('admin.produk.index') }}" class="text-link">Kelola produk →</a>
        </div>
        <div class="low-stock-list">
            @forelse ($produkStokMenipis as $produk)
                <div class="low-stock-item">
                    <div class="product-thumb">
                        @if ($produk->image)
                            <img src="{{ asset('storage/' . $produk->image) }}" alt="{{ $produk->name }}">
                        @else
                            <span>🐾</span>
                        @endif
                    </div>
                    <div class="product-info">
                        <strong>{{ $produk->name }}</strong><small>Rp{{ number_format($produk->price, 0, ',', '.') }}</small>
                    </div>
                    <span class="stock-warning">{{ $produk->stock }} tersisa</span>
                </div>
            @empty
                <div class="empty-state">Tidak ada produk dengan stok menipis. Bagus! 🎉</div>
            @endforelse
        </div>
    </section>
@endsection



@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Mengambil data dari Controller Laravel
        const labelBulan = @json($labelGrafik);
        const dataPenjualan = @json($penjualanBulanan);
        const dataPesanan = @json($jumlahPesananBulanan);

        // Grafik Penjualan Bulanan
        const ctxPenjualan = document
            .getElementById('grafikPenjualan');

        new Chart(ctxPenjualan, {
            type: 'bar',

            data: {
                labels: labelBulan,

                datasets: [{
                    label: 'Total Nilai Pesanan',
                    data: dataPenjualan,
                    backgroundColor: '#F97316',
                    borderRadius: 6,
                    barThickness: 18
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID')
                                    .format(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(value);
                            }
                        }
                    }
                }
            }
        });


        // Grafik Statistik Pesanan
        const ctxPesanan = document
            .getElementById('grafikPesanan');

        new Chart(ctxPesanan, {
            type: 'line',

            data: {
                labels: labelBulan,

                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: dataPesanan,
                    borderColor: '#6366F1',
                    backgroundColor: 'rgba(99, 102, 241, 0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
@endpush

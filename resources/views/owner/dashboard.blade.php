@extends('owner.layout')

@section('judul', 'Laporan Penjualan')

@section('konten')
    <div class="hanya-cetak">
        <h1>Laporan Penjualan {{ config('petshop.nama') }}</h1>
        <p>Periode: {{ $labelPeriode }} | Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <div class="section-heading">
        <div>
            <h2>Laporan Penjualan</h2>
            <p>Ringkasan pesanan yang sudah selesai pada {{ $labelPeriode }}.</p>
        </div>

        <form action="{{ route('owner.dashboard') }}" method="GET" class="tanpa-cetak"
            style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <label for="bulan">Bulan:</label>
            <select name="bulan" id="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach ($namaBulan as $indeks => $nama)
                    <option value="{{ $indeks + 1 }}" {{ $bulan === $indeks + 1 ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>

            <label for="tahun">Tahun:</label>
            <select name="tahun" id="tahun" onchange="this.form.submit()">
                @foreach ($daftarTahun as $itemTahun)
                    <option value="{{ $itemTahun }}" {{ $tahun == $itemTahun ? 'selected' : '' }}>
                        {{ $itemTahun }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="tanpa-cetak" style="display:flex; gap:12px; flex-wrap:wrap; margin:0 0 18px;">
        <a href="{{ route('owner.laporan.export', request()->only('tahun', 'bulan')) }}" class="tombol-detail">
            Export CSV
        </a>

        <button type="button" onclick="window.print()" class="tombol-detail">
            Cetak Laporan
        </button>
    </div>

    <section class="stats-grid">
        <article class="stat-card stat-orange">
            <div class="stat-top">
                <span class="stat-icon">💰</span>
                <span class="stat-caption">Total penjualan</span>
            </div>
            <div class="stat-number">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Dari pesanan selesai</span></div>
        </article>

        <article class="stat-card stat-peach">
            <div class="stat-top">
                <span class="stat-icon">🧾</span>
                <span class="stat-caption">Pesanan selesai</span>
            </div>
            <div class="stat-number">{{ number_format($jumlahPesanan, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Transaksi berhasil</span></div>
        </article>

        <article class="stat-card stat-yellow">
            <div class="stat-top">
                <span class="stat-icon">📊</span>
                <span class="stat-caption">Rata-rata pesanan</span>
            </div>
            <div class="stat-number">Rp{{ number_format($rataRataPesanan, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Nilai per transaksi</span></div>
        </article>

        <article class="stat-card stat-lilac">
            <div class="stat-top">
                <span class="stat-icon">📦</span>
                <span class="stat-caption">Produk terjual</span>
            </div>
            <div class="stat-number">{{ number_format($jumlahProdukTerjual, 0, ',', '.') }}</div>
            <div class="stat-bottom"><span>Total unit terjual</span></div>
        </article>
    </section>

    <section class="panel" id="grafik" style="margin-top:24px;">
        <div class="panel-heading">
            <div>
                <h2>Grafik Tren Penjualan</h2>
                <p>Total penjualan dan jumlah pesanan selesai setiap bulan pada tahun {{ $tahun }}.</p>
            </div>
        </div>

        <div style="position:relative; height:320px; padding:0 8px 8px;">
            <canvas id="grafikPenjualan"></canvas>
        </div>
    </section>

    <section class="panel" id="penjualan-bulanan" style="margin-top:24px;">
        <div class="panel-heading">
            <div>
                <h2>Penjualan per Bulan</h2>
                <p>Pesanan selesai setiap bulan pada tahun {{ $tahun }}.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Pesanan</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($laporanBulanan as $baris)
                        <tr>
                            <td>{{ $baris['bulan'] }}</td>
                            <td>{{ number_format($baris['jumlah'], 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($baris['total'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th>{{ number_format(collect($laporanBulanan)->sum('jumlah'), 0, ',', '.') }}</th>
                        <th>Rp{{ number_format(collect($laporanBulanan)->sum('total'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="panel" id="produk-terlaris" style="margin-top:24px;">
        <div class="panel-heading">
            <div>
                <h2>Produk Terlaris</h2>
                <p>Lima produk dengan jumlah terjual terbanyak pada tahun {{ $tahun }}.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Terjual</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produkTerlaris as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $item->product_name }}</strong></td>
                            <td>{{ number_format($item->total_terjual, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada penjualan selesai pada tahun ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" id="rincian-transaksi" style="margin-top:24px;">
        <div class="panel-heading">
            <div>
                <h2>Rincian Transaksi Selesai</h2>
                <p>Daftar pesanan yang sudah selesai pada {{ $labelPeriode }}.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Kurir</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksi as $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $loop->index }}</td>
                            <td><strong>{{ $item->order_number }}</strong></td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->user->name ?? $item->recipient_name }}</td>
                            <td>{{ $item->courier->name ?? $item->courier_name ?? '-' }}</td>
                            <td>Rp{{ number_format($item->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada transaksi selesai pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $transaksi->onEachSide(1)->links('vendor.pagination.angka-saja') }}
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .hanya-cetak { display: none; }

        @media print {
            .sidebar,
            .sidebar-overlay,
            .topbar,
            .admin-footer,
            .tanpa-cetak,
            .pagination-wrapper {
                display: none !important;
            }

            .hanya-cetak { display: block; margin-bottom: 16px; }
            .hanya-cetak h1 { font-size: 22px; margin: 0 0 4px; }

            .main-panel { margin-left: 0 !important; }

            .page-content {
                max-width: 100% !important;
                padding: 0 !important;
            }

            body { background: #fff !important; }

            .panel,
            .stat-card {
                box-shadow: none !important;
                break-inside: avoid;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const dataBulanan = @json($laporanBulanan);

        const formatRupiah = (angka) =>
            'Rp' + Number(angka).toLocaleString('id-ID');

        new Chart(document.getElementById('grafikPenjualan'), {
            type: 'bar',
            data: {
                labels: dataBulanan.map(item => item.bulan.substring(0, 3)),
                datasets: [
                    {
                        type: 'bar',
                        label: 'Total Penjualan',
                        data: dataBulanan.map(item => item.total),
                        backgroundColor: 'rgba(247, 127, 39, 0.75)',
                        borderRadius: 8,
                        yAxisID: 'yPenjualan',
                    },
                    {
                        type: 'line',
                        label: 'Jumlah Pesanan',
                        data: dataBulanan.map(item => item.jumlah),
                        borderColor: '#4a3a30',
                        backgroundColor: '#4a3a30',
                        tension: 0.3,
                        yAxisID: 'yPesanan',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.yAxisID === 'yPenjualan'
                                ? ctx.dataset.label + ': ' + formatRupiah(ctx.parsed.y)
                                : ctx.dataset.label + ': ' + ctx.parsed.y,
                        },
                    },
                },
                scales: {
                    yPenjualan: {
                        position: 'left',
                        beginAtZero: true,
                        ticks: { callback: (nilai) => formatRupiah(nilai) },
                    },
                    yPesanan: {
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    </script>
@endpush
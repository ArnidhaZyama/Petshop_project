@extends('owner.layout')

@section('judul', 'Laporan Penjualan')

@section('konten')

    <div class="section-heading">
        <div>
            <h2>Laporan Penjualan</h2>
            <p>Ringkasan pesanan yang sudah selesai pada tahun {{ $tahun }}.</p>
        </div>

        <form action="{{ route('owner.dashboard') }}" method="GET">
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

    <section class="panel" style="margin-top:24px;">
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

    <section class="panel" style="margin-top:24px;">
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

@endsection
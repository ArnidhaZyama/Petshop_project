@extends('admin.kategori.layout')

@section('judul', 'Monitoring Kedaluwarsa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('admin/css/kedaluwarsa.css') }}?v=1">
@endpush
@section('konten')
    <div class="expiry-page">
        <div class="expiry-heading">
            <div>
                <h1>Monitoring Kedaluwarsa</h1>
                <p>Pantau masa berlaku persediaan dan cegah produk kedaluwarsa terjual.</p>
            </div>
            <div class="expiry-date">📅 {{ now()->translatedFormat('d F Y') }}</div>
        </div>

        <section class="expiry-summary">
            <article class="expiry-card danger">
                <div class="expiry-card-top"><span>Stok kedaluwarsa</span><span class="expiry-icon">⚠</span></div>
                <div class="expiry-number">{{ number_format($jumlahKedaluwarsa, 0, ',', '.') }}</div>
                <div class="expiry-caption">Unit stok · {{ $totalBatchKedaluwarsa }} batch</div>
            </article>
            <article class="expiry-card warning">
                <div class="expiry-card-top"><span>Segera kedaluwarsa</span><span class="expiry-icon">◷</span></div>
                <div class="expiry-number">{{ number_format($jumlahSegeraKedaluwarsa, 0, ',', '.') }}</div>
                <div class="expiry-caption">Unit stok · {{ $totalBatchSegera }} batch dalam 30 hari</div>
            </article>
            <article class="expiry-card safe">
                <div class="expiry-card-top"><span>Stok aman</span><span class="expiry-icon">✓</span></div>
                <div class="expiry-number">{{ number_format($jumlahAman, 0, ',', '.') }}</div>
                <div class="expiry-caption">Unit stok dengan masa berlaku lebih dari 30 hari</div>
            </article>
            <article class="expiry-card unset">
                <div class="expiry-card-top"><span>Belum diatur</span><span class="expiry-icon">—</span></div>
                <div class="expiry-number">{{ number_format($jumlahBelumDiatur, 0, ',', '.') }}</div>
                <div class="expiry-caption">Unit stok tanpa tanggal kedaluwarsa</div>
            </article>
        </section>

        <section class="expiry-panel">
            <div class="expiry-panel-head">
                <div>
                    <h2>Daftar Persediaan</h2>
                    <p>Data dikelompokkan berdasarkan tanggal kedaluwarsa terdekat.</p>
                </div>
                <a href="{{ route('admin.batch.index') }}" class="expiry-btn expiry-btn-light">Kelola Persediaan</a>
            </div>

            <form action="{{ route('admin.kedaluwarsa.index') }}" method="GET" class="expiry-filters">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama produk atau kode batch...">
                <select name="status" aria-label="Filter status kedaluwarsa">
                    <option value="">Semua status</option>
                    <option value="expired" @selected(request('status') === 'expired')>Kedaluwarsa</option>
                    <option value="soon" @selected(request('status') === 'soon')>Segera kedaluwarsa (30 hari)</option>
                    <option value="safe" @selected(request('status') === 'safe')>Aman</option>
                    <option value="unset" @selected(request('status') === 'unset')>Belum diatur</option>
                </select>
                <button type="submit" class="expiry-btn">Terapkan</button>
                <a href="{{ route('admin.kedaluwarsa.index') }}" class="expiry-btn expiry-btn-light">Reset</a>
            </form>

            <div class="expiry-table-wrap">
                <table class="expiry-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Produk</th>
                            <th>Kode Batch</th>
                            <th>Stok</th>
                            <th>Diterima</th>
                            <th>Kedaluwarsa</th>
                            <th>Sisa Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($persediaan as $index => $batch)
                            @php
                                $tanggalExpired = $batch->expired_at ? \Carbon\Carbon::parse($batch->expired_at) : null;
                                $hariTersisa = $tanggalExpired
                                    ? (int) now()->startOfDay()->diffInDays($tanggalExpired, false)
                                    : null;
                                if (!$tanggalExpired) {
                                    $status = 'unset';
                                    $labelStatus = 'Belum diatur';
                                    $labelWaktu = '—';
                                } elseif ($tanggalExpired->lt(\Carbon\Carbon::today())) {
                                    $status = 'expired';
                                    $labelStatus = 'Kedaluwarsa';
                                    $labelWaktu = 'Lewat ' . abs($hariTersisa) . ' hari';
                                } elseif ($tanggalExpired->lte(\Carbon\Carbon::today()->addDays(30))) {
                                    $status = 'soon';
                                    $labelStatus = 'Segera kedaluwarsa';
                                    $labelWaktu = $hariTersisa === 0 ? 'Hari ini' : $hariTersisa . ' hari lagi';
                                } else {
                                    $status = 'safe';
                                    $labelStatus = 'Aman';
                                    $labelWaktu = $hariTersisa . ' hari lagi';
                                }
                            @endphp
                            <tr>
                                <td>{{ $persediaan->firstItem() + $index }}</td>
                                <td><span
                                        class="expiry-product">{{ $batch->product->name ?? 'Produk tidak tersedia' }}</span><span
                                        class="expiry-sub">ID produk: {{ $batch->product_id }}</span></td>
                                <td>{{ $batch->batch_code ?: 'Tidak ada kode' }}</td>
                                <td class="expiry-stock">{{ number_format($batch->stock_quantity, 0, ',', '.') }}</td>
                                <td>{{ $batch->received_at ? \Carbon\Carbon::parse($batch->received_at)->format('d/m/Y') : '—' }}
                                </td>
                                <td>{{ $tanggalExpired ? $tanggalExpired->format('d/m/Y') : '—' }}</td>
                                <td>{{ $labelWaktu }}</td>
                                <td><span class="expiry-status status-{{ $status }}">{{ $labelStatus }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="expiry-empty">Tidak ada data persediaan yang sesuai dengan
                                    pencarian atau filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="expiry-footer">
                <span>Menampilkan {{ $persediaan->firstItem() ?? 0 }}–{{ $persediaan->lastItem() ?? 0 }} dari
                    {{ $persediaan->total() }} batch</span>
                <div>{{ $persediaan->onEachSide(1)->links('vendor.pagination.angka-saja') }}</div>
            </div>
        </section>

        <div class="expiry-note">
            <strong>Catatan:</strong> Stok batch yang tanggal kedaluwarsanya sudah lewat tidak dihitung sebagai stok layak
            jual. Batch tanpa tanggal kedaluwarsa tetap ditampilkan agar admin dapat melengkapi datanya. Status “Segera
            kedaluwarsa” mencakup tanggal hari ini hingga 30 hari ke depan.
        </div>
    </div>
@endsection

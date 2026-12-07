
@extends('customer.layout')

@section('title', 'Riwayat Pesanan')

@section('konten')

<div class="riwayat-page">

    {{-- HEADER --}}
    <section class="riwayat-header">
        <div>
            <span class="riwayat-eyebrow">AKUN CUSTOMER</span>
            <h1>Riwayat <span>Pesanan</span></h1>
            <p>Pantau semua transaksi dan perjalanan pesananmu di Petshop.</p>
        </div>

        <div class="riwayat-header-icon">
            <i class="fas fa-receipt"></i>
        </div>
    </section>


    {{-- INFORMASI PESANAN --}}
    <section class="riwayat-summary">
        <div class="summary-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>

        <div>
            <span>Total Pesanan Ditampilkan</span>
            <h2>{{ $pesanan->total() }} <small>Pesanan</small></h2>
            <p>Jumlah seluruh transaksi sesuai filter yang dipilih.</p>
        </div>
    </section>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="riwayat-alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="riwayat-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- FILTER PESANAN --}}
    <section class="riwayat-filter-card">

        <div class="filter-title">
            <div>
                <span class="riwayat-eyebrow">CARI TRANSAKSI</span>
                <h3>Filter Pesanan</h3>
            </div>

            <i class="fas fa-sliders-h"></i>
        </div>

        <form action="{{ route('customer.pesanan.index') }}"
              method="GET"
              class="riwayat-filter-form">

            <div class="riwayat-select-wrapper">
                <i class="fas fa-filter"></i>

                <select name="status" id="status">
                    <option value="">Semua Pesanan</option>

                    <option value="pending"
                        {{ $status === 'pending' ? 'selected' : '' }}>
                        Menunggu Pembayaran
                    </option>

                    <option value="processing"
                        {{ $status === 'processing' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="packed"
                        {{ $status === 'packed' ? 'selected' : '' }}>
                        Dikemas
                    </option>

                    <option value="shipped"
                        {{ $status === 'shipped' ? 'selected' : '' }}>
                        Dikirim
                    </option>

                    <option value="completed"
                        {{ $status === 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="cancelled"
                        {{ $status === 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>
            </div>

            <button type="submit" class="riwayat-filter-button">
                <i class="fas fa-search"></i>
                Terapkan Filter
            </button>

            <a href="{{ route('customer.pesanan.index') }}"
               class="riwayat-reset-button">
                Reset Filter
            </a>

        </form>
    </section>


    {{-- DAFTAR PESANAN --}}
    <section class="riwayat-list-section">

        <div class="riwayat-list-heading">
            <div>
                <span class="riwayat-eyebrow">TRANSAKSI KAMU</span>
                <h2>Daftar Pesanan</h2>
            </div>

            <span class="riwayat-count">
                {{ $pesanan->total() }} transaksi
            </span>
        </div>


        @forelse ($pesanan as $item)

            @php
                $statusLabels = [
                    'pending' => 'Menunggu Pembayaran',
                    'processing' => 'Sedang Diproses',
                    'packed' => 'Sedang Dikemas',
                    'shipped' => 'Dalam Pengiriman',
                    'completed' => 'Pesanan Selesai',
                    'cancelled' => 'Pesanan Dibatalkan',
                ];

                $statusIcons = [
                    'pending' => 'fa-clock',
                    'processing' => 'fa-cog',
                    'packed' => 'fa-box',
                    'shipped' => 'fa-truck',
                    'completed' => 'fa-check-circle',
                    'cancelled' => 'fa-times-circle',
                ];
            @endphp

            <article class="riwayat-order-card">

                {{-- BAGIAN ATAS --}}
                <div class="order-card-header">

                    <div class="order-identity">
                        <div class="order-icon">
                            <i class="fas fa-receipt"></i>
                        </div>

                        <div>
                            <span class="order-small-label">NOMOR PESANAN</span>

                            <h3>{{ $item->order_number }}</h3>

                            <p>
                                <i class="far fa-calendar-alt"></i>
                                {{ $item->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <span class="order-status status-{{ $item->status }}">
                        <i class="fas {{ $statusIcons[$item->status] ?? 'fa-info-circle' }}"></i>

                        {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                    </span>

                </div>


                {{-- PEMISAH --}}
                <div class="order-divider"></div>


                {{-- INFORMASI TRANSAKSI --}}
                <div class="order-card-body">

                    <div class="order-information">

                        <div class="order-info-item">
                            <div class="order-info-icon">
                                <i class="fas fa-box-open"></i>
                            </div>

                            <div>
                                <span>Jumlah Produk</span>
                                <strong>{{ $item->items->sum('quantity') }} Item</strong>
                            </div>
                        </div>

                        <div class="order-info-item">
                            <div class="order-info-icon">
                                <i class="fas fa-wallet"></i>
                            </div>

                            <div>
                                <span>Total Pembayaran</span>

                                <strong class="order-total">
                                    Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                    </div>

                    <a href="{{ route('customer.pesanan.show', $item->id) }}"
                       class="order-detail-button">
                        Lihat Detail
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </article>

        @empty

            {{-- PESANAN KOSONG --}}
            <div class="riwayat-empty">

                <div class="empty-order-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>

                <h3>Belum Ada Pesanan</h3>

                <p>
                    @if ($status)
                        Belum ada pesanan dengan status yang kamu pilih.
                        Coba gunakan filter lainnya.
                    @else
                        Kamu belum memiliki riwayat transaksi.
                        Yuk, temukan produk terbaik untuk sahabat berbulu!
                    @endif
                </p>

                @if ($status)
                    <a href="{{ route('customer.pesanan.index') }}"
                       class="empty-order-button">
                        Lihat Semua Pesanan
                    </a>
                @else
                    <a href="{{ route('customer.produk.index') }}"
                       class="empty-order-button">
                        <i class="fas fa-shopping-bag"></i>
                        Mulai Belanja
                    </a>
                @endif

            </div>

        @endforelse


        {{-- PAGINATION --}}
        @if ($pesanan->hasPages())
            <div class="riwayat-pagination">
                {{ $pesanan->onEachSide(1)->links('vendor.pagination.angka-saja') }}
            </div>
        @endif

    </section>

</div>

@endsection

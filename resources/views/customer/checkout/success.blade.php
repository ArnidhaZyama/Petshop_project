
@extends('customer.layout')

@section('judul', 'Pesanan Berhasil')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/checkout-success.css') }}">
@endpush

@section('konten')

<div class="success-page">

    <div class="success-card">

        {{-- Ikon keberhasilan --}}
        <div class="success-icon">
            <span>✓</span>
        </div>

        <div class="success-heading">
            <span class="success-label">PESANAN BERHASIL</span>
            <h1>Terima Kasih Sudah Berbelanja!</h1>
            <p>
                Pesanan kamu berhasil dibuat. Selanjutnya, silakan
                lanjutkan proses pembayaran agar pesanan dapat segera diproses.
            </p>
        </div>

        {{-- Nomor pesanan --}}
        <div class="order-number-box">
            <span>Nomor Pesanan</span>
            <div class="order-number">
                {{ $order->order_number }}
            </div>
            <span class="order-status">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        {{-- Informasi penerima --}}
        <div class="success-section">

            <div class="section-title">
                <span class="section-icon">📦</span>
                <h3>Informasi Pengiriman</h3>
            </div>

            <div class="info-list">
                <div class="info-item">
                    <span>Nama Penerima</span>
                    <strong>{{ $order->recipient_name }}</strong>
                </div>

                <div class="info-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $order->phone }}</strong>
                </div>

                <div class="info-item address-item">
                    <span>Alamat Pengiriman</span>
                    <strong>{{ $order->address }}</strong>
                </div>
            </div>
        </div>

        {{-- Detail produk --}}
        <div class="success-section">

            <div class="section-title">
                <span class="section-icon">🛍️</span>
                <h3>Rincian Pesanan</h3>
            </div>

            <div class="product-list">

                @foreach($order->items as $item)
                    <div class="product-item">
                        <div class="product-info">
                            <strong>{{ $item->product_name }}</strong>
                            <span>{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>

                        <strong class="product-subtotal">
                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

            </div>

            <div class="total-payment">
                <span>Total Pembayaran</span>
                <strong>
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        {{-- Tombol navigasi --}}
        <div class="success-actions">

            <a href="{{ route('customer.pembayaran.show', $order->id) }}"
               class="btn-success btn-primary">
                Lanjut ke Pembayaran
                <span>→</span>
            </a>

            <a href="{{ route('customer.pesanan.index') }}"
               class="btn-success btn-secondary">
                Lihat Riwayat Pesanan
            </a>

            <a href="{{ route('customer.produk.index') }}"
               class="btn-back">
                ← Kembali Belanja
            </a>

        </div>

        <div class="success-footer">
            <span>🐾</span>
            Terima kasih telah mempercayakan kebutuhan hewan kesayanganmu kepada kami.
        </div>

    </div>

</div>

@endsection

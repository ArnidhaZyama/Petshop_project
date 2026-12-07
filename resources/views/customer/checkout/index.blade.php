
@extends('customer.layout')

@section('judul', 'Checkout Pesanan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/checkout.css') }}">
@endpush

@section('konten')

<div class="checkout-page">

    <section class="checkout-heading">
        <div>
            <span class="checkout-eyebrow">SELANGKAH LAGI</span>
            <h1>Selesaikan <span>Pesananmu</span></h1>
            <p>Periksa alamat dan produk sebelum membuat pesanan.</p>
        </div>

        <div class="checkout-heading-icon">🛍️</div>
    </section>

    <a href="{{ route('customer.keranjang.index') }}" class="checkout-back">
        <span>←</span> Kembali ke Keranjang
    </a>

    @if (session('error'))
        <div class="checkout-alert checkout-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="checkout-alert checkout-alert-error">
            <strong>Terdapat kesalahan pada data:</strong>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('customer.checkout.store') }}" method="POST">
        @csrf

        <div class="checkout-layout">

            <div class="checkout-left">

                {{-- ALAMAT PENGIRIMAN --}}
                <section class="checkout-card">
                    <div class="checkout-card-heading">
                        <div class="checkout-section-icon">📍</div>
                        <div>
                            <h2>Alamat Pengiriman</h2>
                            <p>Pilih alamat tujuan pesananmu.</p>
                        </div>
                    </div>

                    @forelse ($alamat as $item)
                        <label class="checkout-address">
                            <input
                                type="radio"
                                name="address_id"
                                value="{{ $item->id }}"
                                @checked(
                                    old('address_id')
                                        ? old('address_id') == $item->id
                                        : $item->is_default
                                )
                                required
                            >

                            <div class="checkout-address-content">
                                <div class="checkout-address-top">
                                    <strong>{{ $item->recipient_name }}</strong>

                                    @if ($item->is_default)
                                        <span class="checkout-default-label">
                                            Alamat Utama
                                        </span>
                                    @endif
                                </div>

                                <p class="checkout-phone">{{ $item->phone }}</p>

                                <p class="checkout-address-text">
                                    {{ $item->full_address }},
                                    {{ $item->district }},
                                    {{ $item->city }},
                                    {{ $item->province }},
                                    {{ $item->postal_code }}
                                </p>
                            </div>
                        </label>
                    @empty
                        <div class="checkout-empty-address">
                            <span>📭</span>
                            <strong>Belum ada alamat pengiriman</strong>
                            <p>Tambahkan alamat terlebih dahulu agar pesanan dapat diproses.</p>
                        </div>
                    @endforelse

                    @error('address_id')
                        <p class="checkout-field-error">{{ $message }}</p>
                    @enderror

                    <a href="{{ route('customer.alamat.create') }}" class="checkout-add-address">
                        + Tambahkan Alamat Baru
                    </a>
                </section>

                {{-- CATATAN PESANAN --}}
                <section class="checkout-card checkout-notes-card">
                    <div class="checkout-card-heading">
                        <div class="checkout-section-icon">📝</div>
                        <div>
                            <h2>Catatan Pesanan</h2>
                            <p>Tambahkan pesan khusus jika diperlukan.</p>
                        </div>
                    </div>

                    <textarea
                        name="notes"
                        class="checkout-textarea"
                        placeholder="Contoh: Mohon hubungi saya sebelum pesanan dikirim."
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="checkout-field-error">{{ $message }}</p>
                    @enderror
                </section>

            </div>

            {{-- RINGKASAN PESANAN --}}
            <aside class="checkout-card checkout-summary">
                <div class="checkout-card-heading">
                    <div class="checkout-section-icon">🧾</div>
                    <div>
                        <h2>Ringkasan Pesanan</h2>
                        <p>Periksa kembali produk yang dibeli.</p>
                    </div>
                </div>

                <div class="checkout-products">
                    @foreach ($keranjang as $item)
                        <div class="checkout-product">
                            <div class="checkout-product-image">
                                @if ($item->product && $item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                    >
                                @else
                                    <span>🐾</span>
                                @endif
                            </div>

                            <div class="checkout-product-info">
                                <strong>
                                    {{ $item->product->name }}
                                </strong>

                                <p>
                                    {{ $item->quantity }} ×
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </p>

                                <span>
                                    Rp {{ number_format(
                                        $item->product->price * $item->quantity,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="checkout-summary-row">
                    <span>Jumlah produk</span>
                    <strong>{{ $keranjang->sum('quantity') }} item</strong>
                </div>

                <div class="checkout-summary-row">
                    <span>Jenis produk</span>
                    <strong>{{ $keranjang->count() }} produk</strong>
                </div>

                <div class="checkout-total">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                    </strong>
                </div>

                <button
                    type="submit"
                    class="checkout-submit"
                    @if ($alamat->isEmpty() || $keranjang->isEmpty()) disabled @endif
                >
                    Buat Pesanan
                    <span>→</span>
                </button>

                <p class="checkout-secure-note">
                    🔒 Pastikan alamat dan produk sudah benar sebelum melanjutkan.
                </p>
            </aside>

        </div>
    </form>

</div>

@endsection

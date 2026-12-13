
@extends('customer.layout')

@section('title', 'Detail Pesanan')

@section('konten')

@php
    $tahapan = [
        'pending' => [
            'label' => 'Pesanan Dibuat',
            'keterangan' => 'Pesanan berhasil dibuat.',
        ],
        'processing' => [
            'label' => 'Pembayaran Disetujui',
            'keterangan' => 'Pesanan mulai diproses oleh Admin.',
        ],
        'packed' => [
            'label' => 'Pesanan Dikemas',
            'keterangan' => 'Produk sedang dipersiapkan.',
        ],
        'shipped' => [
            'label' => 'Pesanan Dikirim',
            'keterangan' => 'Pesanan sedang dalam perjalanan.',
        ],
        'completed' => [
            'label' => 'Pesanan Selesai',
            'keterangan' => 'Pesanan telah selesai.',
        ],
    ];

    $urutan = array_keys($tahapan);
    $statusSekarang = $pesanan->status;
    $posisi = array_search($statusSekarang, $urutan);
    $dibatalkan = $statusSekarang === 'cancelled';

    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'processing' => 'Sedang Diproses',
        'packed' => 'Sedang Dikemas',
        'shipped' => 'Dalam Pengiriman',
        'completed' => 'Pesanan Selesai',
        'cancelled' => 'Pesanan Dibatalkan',
    ];
@endphp

<div class="detail-page">

    {{-- KEMBALI --}}
    <a href="{{ route('customer.pesanan.index') }}" class="detail-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Riwayat Pesanan
    </a>


    {{-- HEADER --}}
    <section class="detail-header">
        <div>
            <span class="detail-eyebrow">INFORMASI TRANSAKSI</span>
            <h1>Detail Pesanan</h1>
            <p>Informasi lengkap mengenai pesanan dan pengirimanmu.</p>
        </div>

        <div class="detail-header-icon">
            <i class="fas fa-receipt"></i>
        </div>
    </section>


    {{-- IDENTITAS PESANAN --}}
    <section class="detail-order-card">
        <div class="detail-order-main">
            <div class="detail-order-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>

            <div>
                <span>NOMOR PESANAN</span>
                <h2>{{ $pesanan->order_number }}</h2>
                <p>
                    <i class="far fa-calendar-alt"></i>
                    {{ $pesanan->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                </p>
            </div>
        </div>

        <span class="detail-status status-{{ $pesanan->status }}">
            {{ $statusLabels[$pesanan->status] ?? ucfirst($pesanan->status) }}
        </span>
    </section>


    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="detail-alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="detail-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="detail-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif


    {{-- TRACKING --}}
    <section class="detail-card">
        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">PERJALANAN PESANAN</span>
                <h2>Status Pesanan</h2>
            </div>

            <div class="detail-heading-icon">
                <i class="fas fa-route"></i>
            </div>
        </div>

        @if ($dibatalkan)

            <div class="detail-cancelled">
                <i class="fas fa-times-circle"></i>
                <div>
                    <strong>Pesanan Dibatalkan</strong>
                    <p>Pesanan ini telah dibatalkan dan tidak dilanjutkan.</p>
                </div>
            </div>

        @elseif ($posisi === false)

            <div class="detail-warning">
                Status pesanan belum dapat ditampilkan.
            </div>

        @else

            <div class="tracking-timeline">
                @foreach ($tahapan as $kode => $tahap)
                    @php
                        $indexTahap = array_search($kode, $urutan);
                        $selesai = $indexTahap <= $posisi;
                        $aktif = $indexTahap === $posisi;
                    @endphp

                    <div class="tracking-item {{ $selesai ? 'is-complete' : '' }} {{ $aktif ? 'is-active' : '' }}">

                        <div class="tracking-marker">
                            @if ($selesai)
                                <i class="fas fa-check"></i>
                            @else
                                {{ $indexTahap + 1 }}
                            @endif
                        </div>

                        <div class="tracking-content">
                            <strong>{{ $tahap['label'] }}</strong>
                            <p>{{ $tahap['keterangan'] }}</p>

                            @if ($aktif)
                                <span class="tracking-current">
                                    Status Saat Ini
                                </span>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

        @endif
    </section>


    {{-- KONFIRMASI PENERIMAAN --}}
    @if ($pesanan->status === 'shipped')
        <section class="detail-confirm-card">
            <div class="confirm-icon">
                <i class="fas fa-box-open"></i>
            </div>

            <div class="confirm-content">
                <h3>Apakah Pesanan Sudah Diterima?</h3>
                <p>
                    Jika barang sudah sampai dan diterima dengan baik,
                    silakan konfirmasi penerimaan pesanan.
                </p>

                <form
                    action="{{ route('customer.pesanan.confirmReceived', $pesanan->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin sudah menerima pesanan ini?');"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="confirm-button">
                        <i class="fas fa-check-circle"></i>
                        Pesanan Diterima
                    </button>
                </form>
            </div>
        </section>
    @endif


    @if ($pesanan->status === 'completed')
        <section class="detail-completed">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Pesanan Berhasil Diselesaikan!</strong>
                <p>
                    Terima kasih telah berbelanja di Petshop kami.
                    Semoga sahabat berbulu kesayanganmu menyukai produknya!
                </p>
            </div>
        </section>
    @endif


    {{-- INFORMASI PENGIRIMAN --}}
    <section class="detail-card">

        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">ALAMAT TUJUAN</span>
                <h2>Informasi Pengiriman</h2>
            </div>

            <div class="detail-heading-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
        </div>

        <div class="shipping-information">

            <div class="shipping-info-item">
                <div class="shipping-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <span>Nama Penerima</span>
                    <strong>{{ $pesanan->recipient_name }}</strong>
                </div>
            </div>

            <div class="shipping-info-item">
                <div class="shipping-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div>
                    <span>Nomor Telepon</span>
                    <strong>{{ $pesanan->phone }}</strong>
                </div>
            </div>

            <div class="shipping-info-item full-width">
                <div class="shipping-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <span>Alamat Lengkap</span>
                    <strong>{{ $pesanan->address }}</strong>
                </div>
            </div>

            <div class="shipping-info-item full-width">
                <div class="shipping-icon">
                    <i class="fas fa-sticky-note"></i>
                </div>
                <div>
                    <span>Catatan</span>
                    <strong>{{ $pesanan->notes ?: 'Tidak ada catatan.' }}</strong>
                </div>
            </div>

        </div>


        <div class="detail-subheading">
            <h3>Informasi Ekspedisi</h3>
        </div>

        @if ($pesanan->courier_name && $pesanan->tracking_number)

            <div class="courier-information">

                <div>
                    <span>Nama Kurir</span>
                    <strong>{{ $pesanan->courier_name }}</strong>
                </div>

                <div>
                    <span>Nomor Resi</span>
                    <strong class="tracking-number">
                        {{ $pesanan->tracking_number }}
                    </strong>
                </div>

            </div>

        @else

            <div class="detail-warning">
                <i class="fas fa-info-circle"></i>
                Informasi kurir dan nomor resi belum tersedia.
                Silakan periksa kembali nanti.
            </div>

        @endif

    </section>


    {{-- PRODUK YANG DIBELI --}}
    <section class="detail-card">

        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">RINCIAN BELANJA</span>
                <h2>Produk yang Dibeli</h2>
            </div>

            <div class="detail-heading-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>
        </div>


        @php
            $ulasan = $pesanan->reviews->keyBy('product_id');
        @endphp

        @foreach ($pesanan->items as $item)

            <div class="detail-item">

                <div class="detail-product">

                    <div class="detail-product-image">

                        @if ($item->product && $item->product->image)
                            <img
                                src="{{ asset('storage/' . $item->product->image) }}"
                                alt="{{ $item->product_name }}"
                                onerror="this.onerror=null;this.src='{{ asset('customer/images/placeholder-product.png') }}';"
                            >
                        @else
                            <div class="product-image-placeholder">
                                <i class="fas fa-paw"></i>
                            </div>
                        @endif

                    </div>

                    <div class="detail-product-info">
                        <h3>{{ $item->product_name }}</h3>

                        <p>
                            {{ $item->quantity }} ×
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </p>

                        <span>
                            Subtotal:
                            <strong>
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </strong>
                        </span>
                    </div>

                </div>

                {{-- ULASAN PRODUK --}}
                @if ($pesanan->status === 'completed' && $item->product_id)
                    @php $ulasanItem = $ulasan->get($item->product_id); @endphp

                    <div class="review-box">
                        @if ($ulasanItem)

                            <div class="review-done">
                                <span class="review-badge">
                                    <i class="fas fa-check-circle"></i> Sudah Diulas
                                </span>

                                <span class="review-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $ulasanItem->rating ? 'is-filled' : '' }}"></i>
                                    @endfor
                                </span>

                                @if ($ulasanItem->comment)
                                    <p class="review-comment">{{ $ulasanItem->comment }}</p>
                                @endif
                            </div>

                            <details class="review-toggle">
                                <summary><i class="far fa-edit"></i> Ubah Ulasan</summary>

                                @include('customer.pesanan._form-ulasan', [
                                    'aksi'         => route('customer.ulasan.update', $ulasanItem->id),
                                    'metode'       => 'PUT',
                                    'produkId'     => $item->product_id,
                                    'itemId'       => $item->id,
                                    'ratingAwal'   => $ulasanItem->rating,
                                    'komentarAwal' => $ulasanItem->comment,
                                    'labelTombol'  => 'Simpan Perubahan',
                                ])
                            </details>

                        @else

                            <details class="review-toggle">
                                <summary><i class="far fa-star"></i> Beri Ulasan</summary>

                                @include('customer.pesanan._form-ulasan', [
                                    'aksi'         => route('customer.ulasan.store', $pesanan->id),
                                    'metode'       => 'POST',
                                    'produkId'     => $item->product_id,
                                    'itemId'       => $item->id,
                                    'ratingAwal'   => 0,
                                    'komentarAwal' => '',
                                    'labelTombol'  => 'Kirim Ulasan',
                                ])
                            </details>

                        @endif
                    </div>
                @endif

            </div>

        @endforeach


        {{-- TOTAL --}}
        <div class="detail-total">
            <span>Total Pembayaran</span>
            <strong>
                Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}
            </strong>
        </div>

    </section>


    {{-- PEMBAYARAN --}}
    <section class="detail-payment-card">

        <div class="detail-payment-icon">
            <i class="fas fa-wallet"></i>
        </div>

        <div class="detail-payment-content">
            <h3>Informasi Pembayaran</h3>
            <p>
                Lihat metode pembayaran dan informasi pembayaran
                untuk pesanan ini.
            </p>
        </div>

        <a
            href="{{ route('customer.pembayaran.show', $pesanan->id) }}"
            class="detail-payment-button"
        >
            Lihat Pembayaran
            <i class="fas fa-arrow-right"></i>
        </a>

    </section>

</div>

@endsection

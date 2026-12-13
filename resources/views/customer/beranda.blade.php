@extends('customer.layout')

@section('judul', 'Beranda')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/beranda.css') }}">
@endpush

@section('konten')

<section class="hero-section">
    <div class="hero-container">

        {{-- KONTEN HERO --}}
        <div class="hero-content">

            <span class="hero-label">
                SELAMAT DATANG DI PETSHOP 🐾
            </span>

            <h1>
                Tempat terbaik untuk
                <span>sahabat berbulu kesayanganmu!</span>
            </h1>

            <p>
                Temukan berbagai makanan, perlengkapan, mainan,
                dan kebutuhan perawatan terbaik untuk hewan
                kesayanganmu. Semua ada di Petshop!
            </p>

            <a href="{{ route('customer.produk.index') }}"
               class="hero-button">
                Belanja Sekarang
                <span>→</span>
            </a>

            <div class="hero-note">
                <span>🐾</span>
                Pilihan terbaik untuk sahabat berbulu kesayanganmu
            </div>

        </div>

        {{-- GAMBAR HERO --}}
        <div class="hero-image">
            <div class="hero-circle"></div>

            <img
                src="{{ asset('customer/images/hero-petshop.png') }}"
                alt="Anjing dan kucing sahabat Petshop"
            >

            <div class="hero-decoration hero-decoration-one">✦</div>
            <div class="hero-decoration hero-decoration-two">🐾</div>
        </div>

    </div>
</section>

{{-- KEUNGGULAN PETSHOP --}}
<section class="benefit-section">
    <div class="benefit-container">

        <div class="benefit-card">
            <div class="benefit-icon">🐾</div>
            <div>
                <h3>Produk Pilihan</h3>
                <p>Berbagai kebutuhan hewan kesayangan tersedia di sini.</p>
            </div>
        </div>

        <div class="benefit-card">
            <div class="benefit-icon">🛍️</div>
            <div>
                <h3>Belanja Mudah</h3>
                <p>Pilih dan pesan produk dengan mudah secara online.</p>
            </div>
        </div>

        <div class="benefit-card">
            <div class="benefit-icon">💳</div>
            <div>
                <h3>Pembayaran Praktis</h3>
                <p>Tersedia pilihan metode pembayaran untuk pesananmu.</p>
            </div>
        </div>

        <div class="benefit-card">
            <div class="benefit-icon">📦</div>
            <div>
                <h3>Pesanan Terpantau</h3>
                <p>Pantau perkembangan pesanan melalui akunmu.</p>
            </div>
        </div>

    </div>
</section>

{{-- KATEGORI PRODUK --}}
<section class="category-section">
    <div class="category-container">

        <div class="category-heading">
            <div>
                <span class="category-label">JELAJAHI PRODUK</span>
                <h2>Kategori Pilihan</h2>
                <p>Temukan berbagai kebutuhan untuk hewan kesayanganmu.</p>
            </div>

            <a href="{{ route('customer.produk.index') }}"
               class="category-all">
                Lihat Semua Produk →
            </a>
        </div>

        <div class="category-grid">

            @forelse ($categories as $category)

                <a href="{{ route('customer.produk.index', ['kategori' => $category->id]) }}"
                   class="category-card">

                    <div class="category-icon">🐾</div>

                    <div class="category-info">
                        <h3>{{ $category->name }}</h3>
                        <p>{{ $category->products_count }} Produk</p>
                    </div>

                    <span class="category-arrow">→</span>

                </a>

            @empty

                <div class="category-empty">
                    <span>🐾</span>
                    <h3>Belum Ada Kategori</h3>
                    <p>Kategori produk akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

    </div>
</section>

{{-- PRODUK PILIHAN --}}
<section class="featured-section">
    <div class="featured-container">

        <div class="featured-heading">
            <div>
                <span class="featured-label">PILIHAN TERBAIK</span>
                <h2>Produk Pilihan untuk Sahabatmu</h2>
                <p>Temukan kebutuhan terbaik untuk hewan kesayanganmu.</p>
            </div>

            <a href="{{ route('customer.produk.index') }}"
               class="featured-all">
                Lihat Semua Produk →
            </a>
        </div>

        <div class="featured-grid">

            @forelse ($products as $product)

                <div class="featured-card">

                    <a href="{{ route('customer.produk.show', $product->id) }}"
                       class="featured-image">

                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                            >
                        @else
                            <div class="featured-no-image">
                                🐾
                                <span>Gambar belum tersedia</span>
                            </div>
                        @endif

                    </a>

                    <div class="featured-info">

                        <span class="featured-category">
                            {{ $product->category->name }}
                        </span>

                        <h3>{{ $product->name }}</h3>

                        @if ($product->reviewsCount() > 0)
                            <div class="card-rating">
                                <span class="card-rating-star">★</span>
                                <strong>{{ number_format($product->averageRating(), 1) }}</strong>
                                <span>({{ $product->reviewsCount() }} ulasan)</span>
                            </div>
                        @else
                            <div class="card-rating is-empty">
                                <span>Belum ada ulasan</span>
                            </div>
                        @endif

                        <div class="featured-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>

                        <a href="{{ route('customer.produk.show', $product->id) }}"
                           class="featured-button">
                            Lihat Detail
                        </a>

                    </div>

                </div>

            @empty

                <div class="featured-empty">
                    <span>🐾</span>
                    <h3>Belum Ada Produk Pilihan</h3>
                    <p>Produk pilihan akan segera hadir.</p>
                </div>

            @endforelse

        </div>

    </div>
</section>

{{-- Banner Promosi --}}
<section class="promo-section">
    <div class="promo-banner">

        <div class="promo-content">
            <span class="promo-label">
                <i class="fas fa-heart"></i>
                Spesial untuk Sahabat Berbulu
            </span>

            <h2>
                Sayangi Mereka dengan
                <span>Produk Terbaik!</span>
            </h2>

            <p>
                Temukan berbagai kebutuhan makanan, mainan, dan
                perlengkapan hewan kesayanganmu hanya di Petshop.
                Berikan yang terbaik untuk sahabat berbulu setiap hari!
            </p>

            <a href="{{ route('customer.produk.index') }}"
               class="promo-button">
                Mulai Belanja Sekarang
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="promo-image">
            <div class="promo-circle"></div>

            <img
                src="{{ asset('customer/images/hero-petshop.png') }}"
                alt="Ilustrasi anjing dan kucing Petshop"
            >
        </div>

        <div class="promo-decoration promo-decoration-one"></div>
        <div class="promo-decoration promo-decoration-two"></div>

    </div>
</section>
@endsection
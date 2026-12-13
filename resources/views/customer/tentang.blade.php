@extends('customer.layout')

@section('title', 'Tentang Kami')

@section('konten')

{{-- HERO TENTANG KAMI --}}
<section class="about-hero">
    <div class="about-hero-content">
        <span class="about-label">
            <i class="fas fa-paw"></i>
            Mengenal Petshop
        </span>

        <h1>
            Sahabat Terbaik untuk
            <span>Hewan Kesayanganmu</span>
        </h1>

        <p>
            Kami hadir untuk membantu kamu memberikan perawatan,
            makanan, dan kebutuhan terbaik bagi sahabat berbulu
            yang menjadi bagian dari keluarga.
        </p>

        <a href="{{ route('customer.produk.index') }}" class="about-button">
            Jelajahi Produk
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="about-hero-image">
        <div class="about-image-circle"></div>
        <img
            src="{{ asset('customer/images/hero-petshop.png') }}"
            alt="Anjing dan kucing Petshop"
        >
    </div>
</section>


{{-- PROFIL PETSHOP --}}
<section class="about-profile">
    <div class="about-profile-image">
        <img
            src="{{ asset('customer/images/hero-petshop.png') }}"
            alt="Sahabat berbulu"
        >
    </div>

    <div class="about-profile-content">
        <span class="section-label">Tentang Kami</span>

        <h2>
            Lebih dari Sekadar
            <span>Tempat Berbelanja</span>
        </h2>

        <p>
            Petshop merupakan toko online yang menyediakan berbagai
            kebutuhan hewan peliharaan. Kami ingin membantu pemilik
            hewan menemukan produk yang sesuai untuk sahabat
            kesayangannya.
        </p>

        <p>
            Mulai dari makanan, perlengkapan, hingga berbagai
            kebutuhan lainnya, semuanya dapat ditemukan dengan
            mudah melalui website Petshop.
        </p>

        <div class="about-highlight">
            <i class="fas fa-heart"></i>
            <span>
                Karena setiap hewan peliharaan layak mendapatkan
                perhatian dan perawatan terbaik.
            </span>
        </div>
    </div>
</section>


{{-- LAYANAN KAMI --}}
<section class="about-services">
    <div class="about-section-heading">
        <span class="section-label">Apa yang Kami Tawarkan?</span>
        <h2>Layanan <span>Kami</span></h2>
        <p>Berbagai kemudahan untuk memenuhi kebutuhan hewan kesayanganmu.</p>
    </div>

    <div class="about-service-grid">

        <div class="about-service-card">
            <div class="service-icon">
                <i class="fas fa-bone"></i>
            </div>
            <h3>Produk Berkualitas</h3>
            <p>
                Menyediakan berbagai pilihan makanan dan kebutuhan
                hewan peliharaan.
            </p>
        </div>

        <div class="about-service-card">
            <div class="service-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <h3>Belanja Online</h3>
            <p>
                Memudahkan customer memilih dan memesan produk
                melalui website.
            </p>
        </div>

        <div class="about-service-card">
            <div class="service-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Pembayaran Praktis</h3>
            <p>
                Mendukung pilihan pembayaran yang tersedia
                pada sistem Petshop.
            </p>
        </div>

        <div class="about-service-card">
            <div class="service-icon">
                <i class="fas fa-truck"></i>
            </div>
            <h3>Pantau Pesanan</h3>
            <p>
                Customer dapat melihat perkembangan status
                pesanan melalui akun masing-masing.
            </p>
        </div>

    </div>
</section>


{{-- KEUNGGULAN --}}
<section class="about-advantages">
    <div class="about-section-heading">
        <span class="section-label">Alasan Memilih Kami</span>
        <h2>Kenapa Belanja di <span>Petshop?</span></h2>
    </div>

    <div class="advantage-list">
        <div class="advantage-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <h3>Pilihan Produk Beragam</h3>
                <p>Temukan berbagai kebutuhan hewan dalam satu tempat.</p>
            </div>
        </div>

        <div class="advantage-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <h3>Proses Pemesanan Mudah</h3>
                <p>Pilih produk dan lakukan pemesanan secara online.</p>
            </div>
        </div>

        <div class="advantage-item">
            <i class="fas fa-check-circle"></i>
            <div>
                <h3>Informasi Pesanan Jelas</h3>
                <p>Pantau status pesanan melalui halaman akun customer.</p>
            </div>
        </div>
    </div>
</section>


{{-- KONTAK --}}
<section class="about-contact">
    <div class="about-contact-content">
        <span class="about-label">Hubungi Kami</span>
        <h2>Ada Pertanyaan atau Butuh Bantuan?</h2>
        <p>
            Kami siap membantu kamu mendapatkan informasi
            mengenai produk dan layanan {{ config('petshop.nama') }}.
        </p>

        <div class="contact-information">
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Alamat</strong>
                    <p>{{ config('petshop.alamat') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Jam Buka</strong>
                    <p>{{ config('petshop.jam_buka') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <strong>WhatsApp</strong>
                    <p>{{ config('petshop.telepon') }}</p>
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email</strong>
                    <p>{{ config('petshop.email') }}</p>
                </div>
            </div>
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:28px;">
            <a href="https://wa.me/{{ config('petshop.whatsapp') }}?text={{ urlencode('Halo ' . config('petshop.nama') . ', saya ingin bertanya tentang produk.') }}"
                target="_blank" rel="noopener" class="about-button">
                <i class="fab fa-whatsapp"></i>
                Hubungi WhatsApp
            </a>

            <a href="{{ config('petshop.maps_url') }}" target="_blank" rel="noopener" class="about-button">
                <i class="fas fa-location-arrow"></i>
                Buka di Google Maps
            </a>
        </div>
    </div>

    <div class="about-contact-decoration">
        <i class="fas fa-paw"></i>
        <span>We Love Pets!</span>
        <p>Care • Love • Happiness</p>
    </div>
</section>


{{-- CTA --}}
<section class="about-cta">
    <h2>Siap Memberikan yang Terbaik untuk Mereka?</h2>
    <p>Temukan kebutuhan sahabat berbulu kesayanganmu sekarang.</p>

    <a href="{{ route('customer.produk.index') }}" class="about-button">
        Mulai Belanja
        <i class="fas fa-arrow-right"></i>
    </a>
</section>

@endsection
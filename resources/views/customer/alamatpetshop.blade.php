@extends('customer.layout')

@section('judul', 'Alamat Petshop')

@section('konten')

{{-- HERO ALAMAT --}}
<section class="about-hero">
    <div class="about-hero-content">
        <span class="about-label">
            <i class="fas fa-map-marker-alt"></i>
            Alamat Petshop
        </span>

        <h1>
            Mampir Langsung ke
            <span>Petshop Kami</span>
        </h1>

        <p>
            Ingin melihat produk secara langsung atau berkonsultasi
            seputar hewan kesayanganmu? Kunjungi petshop kami.
        </p>
    </div>

    <div class="about-hero-image">
        <div class="about-image-circle"></div>
        <img
            src="{{ asset('customer/images/hero-petshop.png') }}"
            alt="Anjing dan kucing Petshop"
        >
    </div>
</section>


{{-- INFORMASI TOKO --}}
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

@endsection
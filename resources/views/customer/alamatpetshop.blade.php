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

        <a href="{{ config('petshop.maps_url') }}" target="_blank" rel="noopener" class="about-button">
            Buka di Google Maps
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


{{-- INFORMASI TOKO --}}
<section class="about-contact">
    <div class="about-contact-content">
        <span class="about-label">Informasi Toko</span>
        <h2>Temukan Kami di Sini</h2>
        <p>
            Berikut alamat dan jam buka petshop kami.
            Kami menunggu kedatanganmu dan sahabat berbulumu.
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
                    <strong>Telepon / WhatsApp</strong>
                    <p>{{ config('petshop.telepon') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="about-contact-decoration">
        <i class="fas fa-paw"></i>
        <span>Sampai Jumpa!</span>
        <p>Kami tunggu kedatanganmu</p>
    </div>
</section>

@endsection
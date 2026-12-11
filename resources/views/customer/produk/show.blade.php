
@extends('customer.layout')

@section('judul', 'Detail Produk')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('customer/css/detail-produk.css') }}">
@endpush

@section('konten')

<main class="halaman-detail">

    {{-- NAVIGASI KEMBALI --}}
    <a href="{{ route('customer.produk.index') }}" class="tombol-kembali">
        ← Kembali ke Katalog
    </a>

    {{-- PESAN --}}
    @if (session('success'))
        <div class="pesan sukses">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="pesan gagal">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="pesan gagal">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="kartu-detail">

        {{-- FOTO PRODUK --}}
        <div class="area-gambar">

            @if ($product->image)

                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="gambar-produk"
                >

            @else

                <div class="gambar-kosong">
                    <span>🐾</span>
                    <p>Belum ada gambar produk</p>
                </div>

            @endif

        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="informasi-produk">

            <span class="label-produk">
                PET CARE COLLECTION
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="harga-produk">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <div class="pembatas"></div>

            {{-- DESKRIPSI --}}
            <div class="bagian-informasi">

                <h3>DESKRIPSI PRODUK</h3>

                <p class="deskripsi-produk">
                    {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                </p>

            </div>

            {{-- STOK --}}
            <div class="bagian-informasi">

                <h3>KETERSEDIAAN PRODUK</h3>

                @if ($stokLayak > 0)

                    <div class="status-stok tersedia">
                        <span class="titik-stok"></span>
                        Tersedia ({{ $stokLayak }} stok)
                    </div>

                @else

                    <div class="status-stok habis">
                        <span class="titik-stok"></span>
                        Stok sedang habis
                    </div>

                @endif

            </div>

            {{-- CUSTOMER LOGIN --}}
            @auth

                @if (Auth::user()->role === 'customer')

                    <form
                        action="{{ route('customer.keranjang.store') }}"
                        method="POST"
                        class="form-keranjang"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="product_id"
                            value="{{ $product->id }}"
                        >

                        <div class="bagian-jumlah">

                            <label for="jumlah">
                                JUMLAH PEMBELIAN
                            </label>

                            <input
                                type="number"
                                id="jumlah"
                                name="quantity"
                                min="1"
                                max="{{ $stokLayak }}"
                                value="{{ old('quantity', 1) }}"
                                required
                                {{ $stokLayak <= 0 ? 'disabled' : '' }}
                            >

                            @error('quantity')
                                <small class="error-input">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <button
                            type="submit"
                            class="tombol-keranjang"
                            {{ $stokLayak <= 0 ? 'disabled' : '' }}
                        >
                            🛒 Tambah ke Keranjang
                        </button>

                    </form>

                @endif

            @endauth

            {{-- GUEST --}}
            @guest

                <div class="guest-shopping">

                    <h3>Ready to shop?</h3>

                    <p>
                        Silakan login atau buat akun terlebih dahulu
                        untuk melanjutkan pembelian produk ini.
                    </p>

                    <a
                        href="{{ route('login') }}"
                        class="tombol-keranjang"
                    >
                        Login untuk Belanja
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="guest-register"
                    >
                        Belum punya akun? Daftar Sekarang
                    </a>

                </div>

            @endguest

        </div>

    </div>

</main>

@endsection
    
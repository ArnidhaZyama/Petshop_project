
@extends('customer.layout')

@section('judul', 'Detail Produk')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/detail-produk.css') }}">
@endpush

@section('konten')
<main class="halaman-detail">

    <a href="{{ route('customer.produk.index') }}" class="tombol-kembali">
        <span>&larr;</span> Kembali ke Katalog
    </a>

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

        <div class="informasi-produk">

            <span class="label-produk">Detail Produk</span>

            <h1>{{ $product->name }}</h1>

            <div class="harga-produk">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <div class="pembatas"></div>

            <div class="bagian-informasi">
                <h3>Deskripsi Produk</h3>

                <p class="deskripsi-produk">
                    {{ $product->description ?: 'Belum ada deskripsi produk.' }}
                </p>
            </div>

            <div class="bagian-informasi">
                <h3>Ketersediaan Produk</h3>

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
                    <label for="jumlah">Jumlah Pembelian</label>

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
                        <small class="error-input">{{ $message }}</small>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="tombol-keranjang"
                    {{ $stokLayak <= 0 ? 'disabled' : '' }}
                >
                    <span>🛒</span>
                    Tambah ke Keranjang
                </button>
            </form>

        </div>
    </div>
</main>
@endsection

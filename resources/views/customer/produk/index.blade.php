@extends('customer.layout')

@section('title', 'Katalog Produk')

@section('konten')

<div class="katalog-page">

    {{-- HEADER KATALOG --}}
    <section class="katalog-hero">
        <div class="katalog-hero-content">
            <span class="katalog-eyebrow">PETSHOP COLLECTION</span>

            <h1>
                Temukan Kebutuhan
                <span>Sahabat Berbulumu</span>
            </h1>

            <p>
                Pilihan makanan, mainan, dan perlengkapan terbaik
                untuk hewan kesayanganmu.
            </p>
        </div>

        <div class="katalog-hero-decoration">
            <span class="paw-decoration">🐾</span>
            <span class="pet-decoration">🐶 🐱</span>
        </div>
    </section>


    {{-- AREA KATALOG --}}
    <section class="katalog-layout">

        {{-- SIDEBAR FILTER --}}
        <aside class="katalog-sidebar">

            <div class="filter-heading">
                <div>
                    <span class="filter-subtitle">TEMUKAN PRODUK</span>
                    <h3>Filter Produk</h3>
                </div>

                <span class="filter-icon">☰</span>
            </div>

            <form action="{{ route('customer.produk.index') }}"
                  method="GET"
                  class="katalog-filter-form">

                {{-- PENCARIAN --}}
                <div class="filter-group">
                    <label for="search">Cari Produk</label>

                    <div class="search-input-wrapper">
                        <span>⌕</span>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            placeholder="Nama produk..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                {{-- KATEGORI --}}
                <div class="filter-group">
                    <label for="kategori">Kategori Produk</label>

                    <select name="kategori" id="kategori">
                        <option value="">Semua Kategori</option>

                        @foreach ($kategori as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ request('kategori') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="filter-submit">
                    Terapkan Filter
                </button>

                <a href="{{ route('customer.produk.index') }}"
                   class="filter-reset">
                    Reset Filter
                </a>

            </form>

            <div class="sidebar-note">
                <span>🐾</span>
                <p>
                    Temukan produk yang tepat untuk
                    sahabat berbulu kesayanganmu.
                </p>
            </div>

        </aside>


        {{-- DAFTAR PRODUK --}}
        <div class="katalog-main">

            {{-- TOOLBAR PRODUK --}}
            <div class="katalog-toolbar">

                <div class="toolbar-information">
                    <span class="toolbar-label">KOLEKSI PETSHOP</span>

                    <h2>Semua Produk</h2>

                    <p>
                        Menampilkan
                        <strong>{{ $produk->firstItem() ?? 0 }}–{{ $produk->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $produk->total() }}</strong>
                        produk
                    </p>
                </div>

            </div>


            {{-- GRID PRODUK --}}
            <div class="produk-grid">

                @forelse ($produk as $item)

                    <article class="produk-card">

                        {{-- GAMBAR PRODUK --}}
                        <a href="{{ route('customer.produk.show', $item->id) }}"
                           class="produk-image-wrapper">

                            @if ($item->image)
                                <img
                                    src="{{ asset('storage/' . $item->image) }}"
                                    alt="{{ $item->name }}"
                                    class="produk-image"
                                >
                            @else
                                <div class="produk-no-image">
                                    <span>🐾</span>
                                    <p>Gambar belum tersedia</p>
                                </div>
                            @endif

                            @if ($item->stok_layak > 0)
                                <span class="produk-badge tersedia-badge">
                                    Tersedia
                                </span>
                            @else
                                <span class="produk-badge habis-badge">
                                    Stok Habis
                                </span>
                            @endif

                        </a>


                        {{-- INFORMASI PRODUK --}}
                        <div class="produk-information">

                            <h3>
                                <a href="{{ route('customer.produk.show', $item->id) }}">
                                    {{ $item->name }}
                                </a>
                            </h3>

                            @if ($item->reviewsCount() > 0)
                                <div class="card-rating">
                                    <span class="card-rating-star">★</span>
                                    <strong>{{ number_format($item->averageRating(), 1) }}</strong>
                                    <span>({{ $item->reviewsCount() }} ulasan)</span>
                                </div>
                            @else
                                <div class="card-rating is-empty">
                                    <span>Belum ada ulasan</span>
                                </div>
                            @endif

                            <div class="produk-price">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>

                            <div class="produk-stock">
                                <span>Stok tersedia</span>

                                <strong class="{{ $item->stok_layak > 0 ? 'stock-green' : 'stock-red' }}">
                                    {{ $item->stok_layak }}
                                </strong>
                            </div>

                            <a href="{{ route('customer.produk.show', $item->id) }}"
                               class="produk-detail-button">
                                Lihat Detail
                                <span>→</span>
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="produk-empty">
                        <div class="empty-icon">🐶</div>

                        <h3>Produk Belum Ditemukan</h3>

                        <p>
                            Maaf, produk yang kamu cari belum tersedia.
                            Coba gunakan kata kunci atau kategori lain.
                        </p>

                        <a href="{{ route('customer.produk.index') }}">
                            Lihat Semua Produk
                        </a>
                    </div>

                @endforelse

            </div>


            {{-- PAGINATION --}}
            @if ($produk->hasPages())
                <div class="katalog-pagination">
                    {{ $produk->onEachSide(1)->links('vendor.pagination.angka-saja') }}
                </div>
            @endif

        </div>

    </section>

</div>

@endsection
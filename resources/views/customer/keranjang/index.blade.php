
@extends('customer.layout')

@section('judul', 'Keranjang Belanja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/keranjang.css') }}">
@endpush

@section('konten')

<div class="keranjang-page">

    {{-- HEADER --}}
    <section class="keranjang-header">
        <div>
            <span class="keranjang-eyebrow">BELANJA KEBUTUHAN HEWAN</span>
            <h1>Keranjang <span>Belanja</span></h1>
            <p>Periksa kembali produk pilihanmu sebelum melanjutkan pembayaran.</p>
        </div>

        <div class="keranjang-header-icon">
            <i class="fas fa-shopping-basket"></i>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="keranjang-alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="keranjang-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="keranjang-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    @if ($keranjang->isEmpty())

        {{-- KERANJANG KOSONG --}}
        <section class="keranjang-empty">
            <div class="empty-icon">
                <i class="fas fa-shopping-basket"></i>
            </div>

            <h2>Keranjangmu Masih Kosong</h2>
            <p>
                Sepertinya kamu belum memilih produk.
                Yuk, temukan kebutuhan terbaik untuk sahabat berbulu kesayanganmu!
            </p>

            <a href="{{ route('customer.produk.index') }}" class="keranjang-primary-button">
                <i class="fas fa-store"></i>
                Mulai Belanja
            </a>
        </section>

    @else

        {{-- INFORMASI JUMLAH --}}
        <div class="keranjang-list-heading">
            <div>
                <span class="keranjang-eyebrow">PRODUK PILIHANMU</span>
                <h2>Daftar Keranjang</h2>
            </div>

            <span class="keranjang-count">
                {{ $keranjang->count() }} jenis produk
            </span>
        </div>

        <div class="keranjang-layout">

            {{-- DAFTAR PRODUK --}}
            <section class="keranjang-list">

                @foreach ($keranjang as $item)
                    <article class="keranjang-item">

                        <div class="keranjang-product-image">
                            @if ($item->product && $item->product->image)
                                <img
                                    src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="{{ $item->product->name }}"
                                >
                            @else
                                <div class="keranjang-image-placeholder">
                                    <i class="fas fa-paw"></i>
                                </div>
                            @endif
                        </div>

                        <div class="keranjang-product-info">

                            <div class="keranjang-product-heading">
                                <div>
                                    <h3>
                                        {{ $item->product->name ?? $item->product_name ?? 'Produk tidak tersedia' }}
                                    </h3>

                                    <span class="keranjang-product-label">
                                        Produk Petshop
                                    </span>
                                </div>

                                <div class="keranjang-product-price">
                                    Rp {{ number_format($item->product->price ?? $item->price ?? 0, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="keranjang-item-bottom">

                                {{-- FORM UPDATE --}}
                                <form
                                    action="{{ route('customer.keranjang.update', $item->id) }}"
                                    method="POST"
                                    class="keranjang-update-form"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <label for="quantity-{{ $item->id }}">Jumlah</label>

                                    <div class="keranjang-quantity-control">
                                        <input
                                            type="number"
                                            id="quantity-{{ $item->id }}"
                                            name="quantity"
                                            min="1"
                                            value="{{ old('quantity', $item->quantity) }}"
                                            required
                                        >

                                        <button type="submit" class="keranjang-update-button">
                                            <i class="fas fa-sync-alt"></i>
                                            Perbarui
                                        </button>
                                    </div>
                                </form>

                                {{-- HAPUS PRODUK --}}
                                <form
                                    action="{{ route('customer.keranjang.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="keranjang-delete-button">
                                        <i class="far fa-trash-alt"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>

                            <div class="keranjang-subtotal">
                                <span>Subtotal Produk</span>
                                <strong>
                                    Rp {{ number_format(($item->product->price ?? $item->price ?? 0) * $item->quantity, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>
                    </article>
                @endforeach

                <a href="{{ route('customer.produk.index') }}" class="keranjang-continue-shopping">
                    <i class="fas fa-arrow-left"></i>
                    Lanjutkan Belanja
                </a>

            </section>

            {{-- RINGKASAN BELANJA --}}
            <aside class="keranjang-summary">

                <div class="summary-heading">
                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <h3>Ringkasan Belanja</h3>
                        <p>Periksa total belanjamu</p>
                    </div>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-row">
                    <span>Jumlah jenis produk</span>
                    <strong>{{ $keranjang->count() }} produk</strong>
                </div>

                <div class="summary-row">
                    <span>Total item</span>
                    <strong>{{ $keranjang->sum('quantity') }} item</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-total">
                    <span>Total Belanja</span>
                    <strong>
                        Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                    </strong>
                </div>

                <p class="summary-note">
                    <i class="fas fa-info-circle"></i>
                    Total pembayaran akan dikonfirmasi kembali pada halaman checkout.
                </p>

                <a href="{{ route('customer.checkout.index') }}" class="keranjang-checkout-button">
                    Lanjutkan ke Checkout
                    <i class="fas fa-arrow-right"></i>
                </a>

                <div class="summary-benefit">
                    <i class="fas fa-shield-alt"></i>
                    <span>Belanja aman dan nyaman untuk hewan kesayanganmu.</span>
                </div>

            </aside>

        </div>

    @endif

</div>

@endsection

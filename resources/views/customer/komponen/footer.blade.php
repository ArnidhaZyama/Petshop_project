
<footer class="customer-footer">
    <div class="footer-container">

        <div class="footer-brand">
            <h2>🐾 {{ config('petshop.nama') }}.</h2>
            <p>
                Semua kebutuhan hewan kesayanganmu
                tersedia di satu tempat.
            </p>
        </div>

        <div class="footer-links">
            <h3>Menu</h3>
            <a href="{{ route('customer.beranda') }}">Beranda</a>
            <a href="{{ route('customer.produk.index') }}">Produk</a>
            <a href="{{ route('customer.pesanan.index') }}">Pesanan Saya</a>
        </div>

        <div class="footer-links">
        <h3>Layanan</h3>
        <a href="{{ route('customer.keranjang.index') }}">Keranjang</a>
        <a href="{{ route('customer.alamat.index') }}">Alamat Pengiriman</a>
    </div>

    <div class="footer-contact footer-links">
        <h3>Petshop</h3>
        <a href="{{ route('customer.alamat-petshop') }}">Alamat Petshop</a>
        <p>Teman terbaik untuk hewan kesayanganmu.</p>
    </div>

    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} {{ config('petshop.nama') }}. All Rights Reserved.
    </div>
</footer>

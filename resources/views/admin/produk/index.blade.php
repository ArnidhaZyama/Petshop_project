@extends('admin.kategori.layout')

@section('judul', 'Manajemen Produk')

@section('konten')

    <div class="kepala">
        <div>
            <h1>Manajemen Produk</h1>
            <p>Kelola seluruh produk yang tersedia di Petshop.</p>
        </div>

        <div class="navigasi">
            <a href="{{ route('admin.dashboard') }}" class="tombol sekunder">
                Dashboard
            </a>

            <a href="{{ route('admin.produk.create') }}" class="tombol utama">
                + Tambah Produk
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="pesan berhasil">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="pesan gagal">
            {{ session('error') }}
        </div>
    @endif

    <div class="kartu">

        <form action="{{ route('admin.produk.index') }}" method="GET" class="pencarian">

            <input type="text" name="search" class="input" placeholder="Cari nama produk..."
                value="{{ $pencarian }}">

            <button type="submit" class="tombol utama">
                Cari
            </button>

            <a href="{{ route('admin.produk.index') }}" class="tombol sekunder">
                Refresh
            </a>
        </form>

        <table class="tabel">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $index => $product)
                    <tr>
                        <td>
                            {{ $products->firstItem() + $index }}
                        </td>

                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    width="65" height="65" style="object-fit: cover; border-radius: 8px;">
                            @else
                                <span>Tidak ada foto</span>
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>
                            {{ $product->category->name ?? 'Kategori tidak tersedia' }}
                        </td>

                        <td>
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td>{{ $product->stock }}</td>

                        <td>
                            <div class="aksi">

                                <a href="{{ route('admin.produk.edit', ['product' => $product->id]) }}"
                                    class="tombol sekunder">
                                    Edit
                                </a>

                                <form action="{{ route('admin.produk.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="tombol bahaya">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="kosong">
                            Belum ada produk yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="jumlah">
            Menampilkan {{ $products->count() }} dari
            {{ $products->total() }} produk.
        </div>

        <div class="pagination">
            {{ $products->onEachSide(1)->links('vendor.pagination.angka-saja') }}
        </div>

    </div>

@endsection


@extends('admin.kategori.layout')

@section('judul', 'Manajemen Kategori')

@section('konten')

<div class="kepala">
    <div>
        <h1>Manajemen Kategori</h1>
        <p>Kelola kategori produk petshop.</p>
    </div>

    <div class="navigasi">
        <a href="{{ route('admin.dashboard') }}" class="tombol sekunder">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('admin.kategori.create') }}" class="tombol utama">
            + Tambah Kategori
        </a>
    </div>
</div>

@if(session('success'))
    <div class="pesan berhasil">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="pesan gagal">
        {{ session('error') }}
    </div>
@endif

<div class="kartu">

    <form action="{{ route('admin.kategori.index') }}"
          method="GET" class="pencarian">

        <input type="text"
               name="search"
               class="input"
               placeholder="Cari nama kategori..."
               value="{{ $pencarian }}">

        <button type="submit" class="tombol utama">
            Cari
        </button>

        <a href="{{ route('admin.kategori.index') }}"
           class="tombol sekunder">
            Refresh
        </a>
    </form>

    <table class="tabel">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $index => $kategori)
                <tr>
                    <td>
                        {{ $categories->firstItem() + $index }}
                    </td>

                    <td>{{ $kategori->name }}</td>

                    <td>{{ $kategori->slug }}</td>

                    <td>{{ $kategori->products_count }}</td>

                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                               class="tombol sekunder">
                                Edit
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                    <td colspan="5" class="kosong">
                        Belum ada data kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="jumlah">
        Menampilkan {{ $categories->count() }} dari
        {{ $categories->total() }} kategori.
    </div>

    <div class="pagination">
        {{ $categories->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>

</div>

@endsection

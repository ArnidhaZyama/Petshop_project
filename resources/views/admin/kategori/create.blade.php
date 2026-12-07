
@extends('admin.kategori.layout')

@section('judul', 'Tambah Kategori')

@section('konten')

<div class="kepala">
    <div>
        <h1>Tambah Kategori</h1>
        <p>Masukkan informasi kategori produk baru.</p>
    </div>

    <a href="{{ route('admin.kategori.index') }}"
       class="tombol sekunder">
        Kembali
    </a>
</div>

<div class="kartu">

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="grup-input">
            <label for="name">Nama Kategori</label>

            <input type="text"
                   id="name"
                   name="name"
                   class="input"
                   value="{{ old('name') }}"
                   placeholder="Contoh: Makanan Kucing"
                   required>

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="slug_preview">Slug Otomatis</label>

            <input type="text"
                   id="slug_preview"
                   class="input"
                   readonly
                   placeholder="Slug akan muncul otomatis">
        </div>

        <div class="navigasi">
            <button type="submit" class="tombol utama">
                Simpan Kategori
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="tombol sekunder">
                Batal
            </a>
        </div>
    </form>

</div>

<script>
    const namaKategori = document.getElementById('name');
    const slugPreview = document.getElementById('slug_preview');

    function buatSlug(teks) {
        return teks.toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    namaKategori.addEventListener('input', function () {
        slugPreview.value = buatSlug(this.value);
    });

    namaKategori.dispatchEvent(new Event('input'));
</script>

@endsection

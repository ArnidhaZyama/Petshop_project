
@extends('admin.kategori.layout')

@section('judul', 'Tambah Produk')

@section('konten')

<div class="kepala">
    <div>
        <h1>Tambah Produk</h1>
        <p>Masukkan informasi produk baru ke dalam sistem.</p>
    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="tombol sekunder">
        Kembali
    </a>
</div>

<div class="kartu">

    <form action="{{ route('admin.produk.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="grup-input">
            <label for="category_id">Kategori Produk</label>

            <select name="category_id" id="category_id" class="input" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('category_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="error">{{ $message }}</div>
            @enderror

            @if($categories->isEmpty())
                <div class="error">
                    Belum ada kategori. Tambahkan kategori terlebih dahulu.
                </div>
            @endif
        </div>

        <div class="grup-input">
            <label for="name">Nama Produk</label>

            <input type="text"
                   name="name"
                   id="name"
                   class="input"
                   value="{{ old('name') }}"
                   placeholder="Contoh: Makanan Kucing Premium"
                   required>

            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="description">Deskripsi Produk</label>

            <textarea name="description"
                      id="description"
                      class="input"
                      rows="5"
                      placeholder="Masukkan deskripsi produk...">{{ old('description') }}</textarea>

            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="price">Harga Produk (Rp)</label>

            <input type="number"
                   name="price"
                   id="price"
                   class="input"
                   value="{{ old('price') }}"
                   min="0"
                   placeholder="Contoh: 50000"
                   required>

            @error('price')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="stock">Jumlah Stok</label>

            <input type="number"
                   name="stock"
                   id="stock"
                   class="input"
                   value="{{ old('stock', 0) }}"
                   min="0"
                   required>

            @error('stock')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="image">Foto Produk</label>

            <input type="file"
                   name="image"
                   id="image"
                   class="input"
                   accept=".jpg,.jpeg,.png,.webp">

            <p class="jumlah">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror

            <img id="preview"
                 src=""
                 alt="Preview foto produk"
                 style="display:none; width:150px; margin-top:15px; border-radius:10px;">
        </div>

        <div class="navigasi">
            <button type="submit" class="tombol utama">
                Simpan Produk
            </button>

            <a href="{{ route('admin.produk.index') }}"
               class="tombol sekunder">
                Batal
            </a>
        </div>

    </form>

</div>

<script>
    const inputGambar = document.getElementById('image');
    const previewGambar = document.getElementById('preview');

    inputGambar.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            previewGambar.src = URL.createObjectURL(file);
            previewGambar.style.display = 'block';
        } else {
            previewGambar.removeAttribute('src');
            previewGambar.style.display = 'none';
        }
    });
</script>

@endsection

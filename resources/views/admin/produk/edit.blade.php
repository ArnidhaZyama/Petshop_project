
@extends('admin.kategori.layout')

@section('judul', 'Edit Produk')

@section('konten')

<div class="kepala">
    <div>
        <h1>Edit Produk</h1>
        <p>Perbarui informasi produk yang tersedia.</p>
    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="tombol sekunder">
        Kembali
    </a>
</div>

<div class="kartu">

    <form action="{{ route('admin.produk.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grup-input">
            <label for="category_id">Kategori Produk</label>

            <select name="category_id" id="category_id" class="input" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('category_id', $product->category_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="name">Nama Produk</label>

            <input type="text"
                   name="name"
                   id="name"
                   class="input"
                   value="{{ old('name', $product->name) }}"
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
                      rows="5">{{ old('description', $product->description) }}</textarea>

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
                   value="{{ old('price', $product->price) }}"
                   min="0"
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
                   value="{{ old('stock', $product->stock) }}"
                   min="0"
                   required>

            @error('stock')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label>Foto Produk Saat Ini</label>

            @if($product->image)
                <div>
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        width="150"
                        style="border-radius:10px; object-fit:cover;"
                    >
                </div>
            @else
                <p class="jumlah">Produk belum memiliki foto.</p>
            @endif
        </div>

        <div class="grup-input">
            <label for="image">Ganti Foto Produk</label>

            <input type="file"
                   name="image"
                   id="image"
                   class="input"
                   accept=".jpg,.jpeg,.png,.webp">

            <p class="jumlah">
                Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
            </p>

            @error('image')
                <div class="error">{{ $message }}</div>
            @enderror

            <img id="preview"
                 src=""
                 alt="Preview foto produk baru"
                 style="display:none; width:150px; margin-top:15px; border-radius:10px;">
        </div>

        <div class="navigasi">
            <button type="submit" class="tombol utama">
                Simpan Perubahan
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

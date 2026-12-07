
@extends('admin.kategori.layout')

@section('judul', 'Edit Persediaan')

@section('konten')

<div class="kepala">
    <div>
        <h1>Edit Persediaan</h1>
        <p>Perbarui informasi stok dan tanggal kedaluwarsa.</p>
    </div>

    <a href="{{ route('admin.batch.index') }}"
       class="tombol sekunder">
        Kembali
    </a>
</div>

<div class="kartu">

    <form action="{{ route('admin.batch.update', ['batch' => $batch->id]) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="grup-input">
            <label for="product_id">Pilih Produk</label>

            <select name="product_id" id="product_id" class="input" required>
                <option value="">-- Pilih Produk --</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id', $batch->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>

            @error('product_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="batch_code">Kode Persediaan</label>

            <input type="text"
                   name="batch_code"
                   id="batch_code"
                   class="input"
                   value="{{ old('batch_code', $batch->batch_code) }}">

            @error('batch_code')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="stock_quantity">Jumlah Stok</label>

            <input type="number"
                   name="stock_quantity"
                   id="stock_quantity"
                   class="input"
                   min="0"
                   value="{{ old('stock_quantity', $batch->stock_quantity) }}"
                   required>

            @error('stock_quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="received_at">Tanggal Barang Diterima</label>

            <input type="date"
                   name="received_at"
                   id="received_at"
                   class="input"
                   value="{{ old('received_at', $batch->received_at) }}">

            @error('received_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grup-input">
            <label for="expired_at">Tanggal Kedaluwarsa</label>

            <input type="date"
                   name="expired_at"
                   id="expired_at"
                   class="input"
                   value="{{ old('expired_at', $batch->expired_at) }}">

            @error('expired_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="navigasi">
            <button type="submit" class="tombol utama">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.batch.index') }}"
               class="tombol sekunder">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection

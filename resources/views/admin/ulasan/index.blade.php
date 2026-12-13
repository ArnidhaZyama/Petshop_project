@extends('admin.kategori.layout')

@section('judul', 'Moderasi Ulasan')

@section('konten')

<div class="kepala">
    <div>
        <h1>Moderasi Ulasan Pelanggan</h1>
        <p>Pantau dan kelola ulasan produk yang dikirimkan oleh pelanggan.</p>
    </div>

    <div class="navigasi">
        <a href="{{ route('admin.dashboard') }}" class="tombol sekunder">
            Kembali ke Dashboard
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

    <form action="{{ route('admin.ulasan.index') }}"
          method="GET" class="pencarian">

        <input type="text"
               name="search"
               class="input"
               placeholder="Cari produk, pelanggan, atau komentar..."
               value="{{ $pencarian }}">

        <select name="rating" class="input" style="max-width: 180px;">
            <option value="">Semua Rating</option>
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" {{ (string) $rating === (string) $i ? 'selected' : '' }}>
                    {{ $i }} Bintang
                </option>
            @endfor
        </select>

        <button type="submit" class="tombol utama">
            Cari
        </button>

        <a href="{{ route('admin.ulasan.index') }}"
           class="tombol sekunder">
            Refresh
        </a>
    </form>

    <table class="tabel">
        <thead>
            <tr>
                <th>No.</th>
                <th>Produk</th>
                <th>Pelanggan</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reviews as $index => $review)
                <tr>
                    <td>
                        {{ $reviews->firstItem() + $index }}
                    </td>

                    <td>
                        <strong>{{ $review->product->name ?? 'Produk dihapus' }}</strong><br>
                        <small>{{ $review->order->order_number ?? '-' }}</small>
                    </td>

                    <td>{{ $review->user->name ?? 'Pelanggan' }}</td>

                    <td style="color: #f5822a; font-weight: 700; white-space: nowrap;">
                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        <span style="color: #49362c;">({{ $review->rating }})</span>
                    </td>

                    <td style="max-width: 320px;">
                        {{ $review->comment ?: '— Tanpa komentar —' }}
                    </td>

                    <td style="white-space: nowrap;">
                        {{ $review->created_at?->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        <div class="aksi">
                            <form action="{{ route('admin.ulasan.destroy', $review->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus ulasan pelanggan ini?')">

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
                        Belum ada ulasan pelanggan yang masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="jumlah">
        Menampilkan {{ $reviews->count() }} dari
        {{ $reviews->total() }} ulasan.
    </div>

    <div class="pagination">
        {{ $reviews->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>

</div>

@endsection
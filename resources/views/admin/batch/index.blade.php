
@extends('admin.kategori.layout')

@section('judul', 'Kelola Persediaan')

@section('konten')

<div class="kepala">
    <div>
        <h1>Kelola Persediaan</h1>
        <p>Kelola stok produk dan pantau tanggal kedaluwarsa.</p>
    </div>

    <div class="navigasi">
        <a href="{{ route('admin.dashboard') }}" class="tombol sekunder">
            Dashboard
        </a>

        <a href="{{ route('admin.batch.create') }}" class="tombol utama">
            + Tambah Persediaan
        </a>
    </div>
</div>

@if(session('success'))
    <div class="pesan berhasil">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="pesan gagal">{{ session('error') }}</div>
@endif

<div class="kartu">

    <form action="{{ route('admin.batch.index') }}"
          method="GET"
          class="pencarian">

        <input type="text"
               name="search"
               class="input"
               placeholder="Cari kode persediaan atau nama produk..."
               value="{{ $pencarian }}">

        <button type="submit" class="tombol utama">Cari</button>

        <a href="{{ route('admin.batch.index') }}"
           class="tombol sekunder">Reset</a>
    </form>

    <table class="tabel">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Kode Persediaan</th>
                <th>Jumlah Stok</th>
                <th>Tanggal Diterima</th>
                <th>Tanggal Kedaluwarsa</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($batches as $index => $batch)
                @php
                    $tanggalHariIni = \Carbon\Carbon::today();
                    $tanggalExpired = $batch->expired_at
                        ? \Carbon\Carbon::parse($batch->expired_at)
                        : null;

                    if (!$tanggalExpired) {
                        $status = 'Belum diatur';
                    } elseif ($tanggalExpired->lt($tanggalHariIni)) {
                        $status = 'Kedaluwarsa';
                    } elseif ($tanggalExpired->lte($tanggalHariIni->copy()->addDays(30))) {
                        $status = 'Segera kedaluwarsa';
                    } else {
                        $status = 'Aman';
                    }
                @endphp

                <tr>
                    <td>{{ $batches->firstItem() + $index }}</td>

                    <td>
                        {{ $batch->product->name ?? 'Produk tidak tersedia' }}
                    </td>

                    <td>{{ $batch->batch_code ?? '-' }}</td>

                    <td>{{ $batch->stock_quantity }}</td>

                    <td>
                        {{ $batch->received_at
                            ? \Carbon\Carbon::parse($batch->received_at)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $tanggalExpired
                            ? $tanggalExpired->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        @if($status === 'Kedaluwarsa')
                            <span style="color:#c0392b;font-weight:bold;">
                                {{ $status }}
                            </span>
                        @elseif($status === 'Segera kedaluwarsa')
                            <span style="color:#d68910;font-weight:bold;">
                                {{ $status }}
                            </span>
                        @elseif($status === 'Aman')
                            <span style="color:#27834a;font-weight:bold;">
                                {{ $status }}
                            </span>
                        @else
                            <span>{{ $status }}</span>
                        @endif
                    </td>

                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.batch.edit', ['batch' => $batch->id]) }}"
                               class="tombol sekunder">
                                Edit
                            </a>

                            <form action="{{ route('admin.batch.destroy', ['batch' => $batch->id]) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data persediaan ini?')">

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
                    <td colspan="8" class="kosong">
                        Belum ada data persediaan produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="jumlah">
        Menampilkan {{ $batches->count() }} dari
        {{ $batches->total() }} data persediaan.
    </div>

    <div class="pagination">
        {{ $batches->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>

</div>

@endsection

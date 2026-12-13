@extends('owner.layout')

@section('judul', 'Data Pelanggan')

@section('konten')

<div class="kepala">
    <div>
        <h1>Data Pelanggan</h1>
        <p>Daftar akun pelanggan (hanya untuk dilihat). Total {{ $pelanggan->total() }} pelanggan.</p>
    </div>
</div>

<div class="kartu">

    <form action="{{ route('owner.customers.index') }}" method="GET" class="pencarian"
          style="margin-bottom:18px;">
        <input type="text" name="search" class="input"
               placeholder="Cari nama atau email..." value="{{ $cari }}">
        <button type="submit" class="tombol utama">Cari</button>
        <a href="{{ route('owner.customers.index') }}" class="tombol sekunder">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Bergabung</th>
                    <th>Pesanan Selesai</th>
                    <th>Total Belanja</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pelanggan as $akun)
                    <tr>
                        <td>{{ $pelanggan->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $akun->name }}</strong></td>
                        <td>{{ $akun->email }}</td>
                        <td>{{ $akun->created_at->format('d-m-Y') }}</td>
                        <td>{{ number_format($akun->jumlah_pesanan_selesai, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($akun->total_belanja ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada akun pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $pelanggan->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>
</div>

@endsection
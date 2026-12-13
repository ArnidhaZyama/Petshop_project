@extends('owner.layout')

@section('judul', 'Akun Staf')

@section('konten')

<div class="kepala">
    <div>
        <h1>Akun Staf</h1>
        <p>Kelola akun Admin dan Kurir petshop.</p>
    </div>

    <a href="{{ route('owner.staff.create') }}" class="tombol utama">+ Tambah Akun</a>
</div>

<div class="kartu">

    <form action="{{ route('owner.staff.index') }}" method="GET" class="pencarian"
          style="margin-bottom:18px;">
        <input type="text" name="search" class="input"
               placeholder="Cari nama atau email..." value="{{ $cari }}">
        <button type="submit" class="tombol utama">Cari</button>
        <a href="{{ route('owner.staff.index') }}" class="tombol sekunder">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Pengantaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($staf as $akun)
                    <tr>
                        <td>{{ $staf->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $akun->name }}</strong></td>
                        <td>{{ $akun->email }}</td>
                        <td>
                            <span class="status-pill {{ $akun->role === 'admin' ? 'status-blue' : 'status-orange' }}">
                                {{ $akun->role === 'admin' ? 'Admin' : 'Kurir' }}
                            </span>
                        </td>
                        <td>
                            @if ($akun->role === 'courier')
                                <small>Dikemas: {{ $akun->jumlah_dikemas }}</small><br>
                                <small>Diantar: {{ $akun->jumlah_diantar }}</small><br>
                                <small>Selesai: {{ $akun->jumlah_selesai }}</small>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('owner.staff.edit', $akun->id) }}"
                                   class="tombol sekunder">Edit</a>

                                <form action="{{ route('owner.staff.destroy', $akun->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">Belum ada akun staf.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $staf->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>
</div>

@endsection
@extends('owner.layout')

@section('judul', 'Tambah Akun Staf')

@section('konten')

<div class="kepala">
    <div>
        <h1>Tambah Akun Staf</h1>
        <p>Buat akun Kurir atau Admin baru.</p>
    </div>

    <a href="{{ route('owner.staff.index') }}" class="tombol sekunder">Kembali</a>
</div>

<div class="kartu">
    <form action="{{ route('owner.staff.store') }}" method="POST">
        @include('owner.staff._form')

        <div class="navigasi">
            <button type="submit" class="tombol utama">Simpan Akun</button>
            <a href="{{ route('owner.staff.index') }}" class="tombol sekunder">Batal</a>
        </div>
    </form>
</div>

@endsection
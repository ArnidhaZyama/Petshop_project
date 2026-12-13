@extends('owner.layout')

@section('judul', 'Ubah Akun Staf')

@section('konten')

<div class="kepala">
    <div>
        <h1>Ubah Akun Staf</h1>
        <p>Perbarui data atau atur ulang password akun ini.</p>
    </div>

    <a href="{{ route('owner.staff.index') }}" class="tombol sekunder">Kembali</a>
</div>

<div class="kartu">
    <form action="{{ route('owner.staff.update', $staff->id) }}" method="POST">
        @method('PUT')
        @include('owner.staff._form', ['staff' => $staff])

        <div class="navigasi">
            <button type="submit" class="tombol utama">Simpan Perubahan</button>
            <a href="{{ route('owner.staff.index') }}" class="tombol sekunder">Batal</a>
        </div>
    </form>
</div>

@endsection
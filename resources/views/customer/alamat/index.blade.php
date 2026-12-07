@extends('customer.layout')

@section('title', 'Alamat Pengiriman')

@section('konten')

<div class="alamat-page">

    <section class="alamat-header">
        <div>
            <span class="alamat-eyebrow">PENGELOLAAN AKUN</span>
            <h1>Alamat <span>Pengiriman</span></h1>
            <p>Kelola alamat pengiriman untuk memudahkan proses belanja sahabat berbulu.</p>
        </div>

        <div class="alamat-header-icon">
            <i class="fas fa-map-marked-alt"></i>
        </div>
    </section>

    @if(session('success'))
        <div class="alamat-alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alamat-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alamat-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Periksa kembali data alamat:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="alamat-toolbar">
        <div>
            <span class="alamat-eyebrow">ALAMAT TERSIMPAN</span>
            <h2>Daftar Alamat</h2>
            <p>{{ $alamat->count() }} alamat tersimpan</p>
        </div>

        <a href="{{ route('customer.alamat.create') }}" class="alamat-add-button">
            <i class="fas fa-plus"></i>
            Tambah Alamat
        </a>
    </section>

    @if($alamat->isEmpty())

        <div class="alamat-empty">
            <div class="alamat-empty-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>

            <h3>Belum Ada Alamat</h3>
            <p>Kamu belum menyimpan alamat pengiriman. Tambahkan alamat agar proses checkout lebih mudah.</p>

            <a href="{{ route('customer.alamat.create') }}" class="alamat-add-button">
                <i class="fas fa-plus"></i>
                Tambahkan Alamat Pertama
            </a>
        </div>

    @else

        <div class="alamat-list">

            @foreach($alamat as $item)

                <article class="alamat-card">

                    <div class="alamat-card-top">
                        <div class="alamat-recipient-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="alamat-recipient">
                            <h3>{{ $item->recipient_name }}</h3>
                            <p>
                                <i class="fas fa-phone-alt"></i>
                                {{ $item->phone }}
                            </p>
                        </div>

                        @if($item->is_default)
                            <span class="alamat-main-badge">
                                <i class="fas fa-check-circle"></i>
                                Alamat Utama
                            </span>
                        @endif
                    </div>

                    <div class="alamat-card-divider"></div>

                    <div class="alamat-detail">
                        <div class="alamat-detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>

                        <div>
                            <span>Alamat Lengkap</span>
                            <p>{{ $item->full_address }}</p>
                            <p>
                                {{ $item->district }},
                                {{ $item->city }},
                                {{ $item->province }}
                                {{ $item->postal_code }}
                            </p>
                        </div>
                    </div>

                    <div class="alamat-card-actions">

                        <a href="{{ route('customer.alamat.edit', $item->id) }}"
                           class="alamat-action edit">
                            <i class="fas fa-edit"></i>
                            Edit
                        </a>

                        @if(!$item->is_default)
                            <form action="{{ route('customer.alamat.default', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="alamat-action primary">
                                    <i class="fas fa-star"></i>
                                    Jadikan Utama
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('customer.alamat.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="alamat-action delete">
                                <i class="fas fa-trash-alt"></i>
                                Hapus
                            </button>
                        </form>

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</div>

@endsection
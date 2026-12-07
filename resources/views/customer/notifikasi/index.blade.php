
@extends('customer.layout')

@section('judul', 'Notifikasi')


@section('konten')
<div class="notifikasi-container">

    <div class="notifikasi-header">
        <div>
            <h1>Notifikasi</h1>
            <p>Informasi terbaru mengenai pesanan dan pembayaran kamu.</p>
        </div>

        @if(auth()->user()->unreadNotifications()->exists())
            <form action="{{ route('customer.notifikasi.baca-semua') }}" method="POST">
                @csrf
                <button type="submit" class="btn-baca-semua">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="notifikasi-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="notifikasi-list">
        @forelse($notifications as $notification)
            <div class="notifikasi-item {{ $notification->read_at ? 'sudah-dibaca' : 'belum-dibaca' }}">

                <div class="notifikasi-icon">🔔</div>

                <div class="notifikasi-content">
                    <h3>
                        {{ $notification->data['judul'] ?? 'Notifikasi Petshop' }}
                    </h3>

                    <p>
                        {{ $notification->data['pesan'] ?? 'Ada informasi terbaru untuk kamu.' }}
                    </p>

                    <small>
                        {{ $notification->created_at->diffForHumans() }}
                    </small>
                </div>

                <div class="notifikasi-action">
                    @if(!$notification->read_at)
                        <form action="{{ route('customer.notifikasi.baca', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-notifikasi">
                                Lihat Detail
                            </button>
                        </form>
                    @else
                        <a href="{{ $notification->data['url'] ?? route('customer.notifikasi.index') }}"
                           class="btn-notifikasi">
                            Lihat Detail
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="notifikasi-kosong">
                <div>🔔</div>
                <h3>Belum Ada Notifikasi</h3>
                <p>Notifikasi pesanan dan pembayaran kamu akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    <div class="notifikasi-pagination">
        {{ $notifications->links() }}
    </div>

</div>
@endsection
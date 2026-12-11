@extends('courier.layout')

@section('judul', 'Pesanan Saya')

@section('konten')

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Pesanan Saya</h2>
                <p>Daftar pesanan yang ditugaskan kepadamu untuk diantar.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Penerima</th>
                        <th>Telepon</th>
                        <th>Alamat Pengiriman</th>
                        <th>Resi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($pesanan->currentPage() - 1) * $pesanan->perPage() }}</td>

                            <td>
                                <strong>{{ $item->order_number }}</strong><br>
                                <small>{{ $item->items->sum('quantity') }} item</small>
                            </td>

                            <td>{{ $item->recipient_name }}</td>

                            <td>
                                <a href="tel:{{ $item->phone }}" class="text-link">{{ $item->phone }}</a>
                            </td>

                            <td>{{ $item->address }}</td>

                            <td>{{ $item->tracking_number ?? '-' }}</td>

                            <td>
                                @if ($item->status === 'packed')
                                    <span class="status-pill status-orange">Dikemas</span>
                                @else
                                    <span class="status-pill status-blue">Dikirim</span>
                                @endif
                            </td>

                            <td>
                                @if ($item->status === 'packed')
                                    <form action="{{ route('courier.pesanan.pickup', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Ambil paket ini untuk diantar?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="tombol-detail">
                                            Ambil &amp; Antar
                                        </button>
                                    </form>
                                @else
                                    <span class="muted-note">Dalam pengantaran</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada pesanan yang ditugaskan kepadamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $pesanan->onEachSide(1)->links('vendor.pagination.angka-saja') }}
        </div>
    </section>

@endsection
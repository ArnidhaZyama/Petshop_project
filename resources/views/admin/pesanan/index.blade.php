@extends('admin.kategori.layout')

@section('judul', 'Manajemen Pesanan')

@section('konten')

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Manajemen Pesanan</h2>
                <p>Daftar seluruh pesanan yang masuk dari pelanggan.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>

                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Nama Penerima</th>
                        <th>Tanggal</th>
                        <th>Total Pesanan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($pesanan->currentPage() - 1) * $pesanan->perPage() }}</td>

                            <td>
                                <strong>{{ $item->order_number }}</strong>
                            </td>

                            <td>{{ $item->recipient_name }}</td>

                            <td>
                                {{ $item->created_at?->format('d/m/Y') }}
                            </td>

                            <td>
                                Rp{{ number_format($item->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status-pill">
                                    {{ ucfirst($item->status ?? 'Pending') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.pesanan.show', $item->id) }}" class="tombol-detail">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada pesanan yang masuk.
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

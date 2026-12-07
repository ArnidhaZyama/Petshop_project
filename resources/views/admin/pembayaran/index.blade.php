
@extends('admin.kategori.layout')

@section('judul', 'Verifikasi Pembayaran')

@section('konten')

<section class="panel">

    <div class="panel-heading">
        <div>
            <h2>Verifikasi Pembayaran</h2>
            <p>Daftar pembayaran pelanggan yang menunggu verifikasi.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Pesanan</th>
                    <th>Nama Pelanggan</th>
                    <th>Metode</th>
                    <th>Total Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}
                        </td>

                        <td>
                            <strong>
                                {{ $payment->order->order_number ?? '-' }}
                            </strong>
                        </td>

                        <td>
                            {{ $payment->order->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                        </td>

                        <td>
                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $payment->created_at?->format('d/m/Y') }}
                        </td>

                        <td>
                            <span class="status-pill">
                                Menunggu Verifikasi
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.pembayaran.show', $payment->id) }}"
                                class="tombol-detail"
                            >
                                Periksa →
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            Belum ada pembayaran yang menunggu verifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $payments->onEachSide(1)->links('vendor.pagination.angka-saja') }}
    </div>

</section>

@endsection

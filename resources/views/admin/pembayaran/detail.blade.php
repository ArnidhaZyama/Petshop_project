
@extends('admin.kategori.layout')

@section('judul', 'Detail Pembayaran')

@section('konten')

<section class="panel">

    <div class="panel-heading">
        <div>
            <h2>Detail Pembayaran</h2>
            <p>Periksa informasi dan bukti transfer pelanggan.</p>
        </div>

        <a href="{{ route('admin.pembayaran.index') }}"
           class="tombol-detail">
            ← Kembali
        </a>
    </div>

    {{-- Informasi Pesanan --}}
    <div style="padding:20px; margin-bottom:20px; background:#f8faf9; border-radius:10px;">

        <h3 style="margin-bottom:15px;">Informasi Pesanan</h3>

        <p style="margin-bottom:10px;">
            Nomor Pesanan:
            <strong>{{ $payment->order->order_number ?? '-' }}</strong>
        </p>

        <p style="margin-bottom:10px;">
            Nama Pelanggan:
            <strong>{{ $payment->order->user->name ?? '-' }}</strong>
        </p>

        <p style="margin-bottom:10px;">
            Nama Penerima:
            <strong>{{ $payment->order->recipient_name ?? '-' }}</strong>
        </p>

        <p style="margin-bottom:10px;">
            Nomor Telepon:
            <strong>{{ $payment->order->phone ?? '-' }}</strong>
        </p>

        <p style="margin-bottom:10px;">
            Metode Pembayaran:
            <strong>
                {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
            </strong>
        </p>

        <p>
            Total Pembayaran:
            <strong>
                Rp{{ number_format($payment->amount, 0, ',', '.') }}
            </strong>
        </p>

    </div>

    {{-- Rincian Produk --}}
    <div style="margin-bottom:25px;">

        <h3 style="margin-bottom:15px;">Rincian Produk</h3>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($payment->order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>

                            <td>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td>
                                Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    {{-- Bukti Transfer --}}
    <div style="margin-bottom:25px;">

        <h3 style="margin-bottom:15px;">Bukti Transfer</h3>

        @if($payment->proof_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($payment->proof_path))

            <a href="{{ asset('storage/' . $payment->proof_path) }}"
               target="_blank">

                <img
                    src="{{ asset('storage/' . $payment->proof_path) }}"
                    alt="Bukti Transfer Pelanggan"
                    style="max-width:500px; width:100%; border-radius:10px; border:1px solid #ddd;"
                >

            </a>

            <p style="margin-top:10px; color:#777;">
                Klik gambar untuk melihat ukuran penuh.
            </p>

        @else

            <p class="empty-state">
                Bukti transfer belum tersedia atau file tidak ditemukan.
            </p>

        @endif

    </div>

    {{-- Tombol Verifikasi --}}
    @if($payment->payment_status === 'waiting_verification')

        <div style="display:flex; gap:12px; flex-wrap:wrap;">

            <form
                action="{{ route('admin.pembayaran.approve', $payment->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
            >
                @csrf
                @method('PATCH')

                <button type="submit"
                    style="padding:12px 20px; background:#278653; color:white; border:0; border-radius:7px; cursor:pointer;">
                    ✓ Setujui Pembayaran
                </button>
            </form>

            <form
                action="{{ route('admin.pembayaran.reject', $payment->id) }}"
                method="POST"
                style="flex:1; min-width:250px;"
            >
                @csrf
                @method('PATCH')

                <label style="display:block; margin-bottom:8px;">
                    Alasan Penolakan
                </label>

                <textarea
                    name="notes"
                    rows="3"
                    required
                    maxlength="1000"
                    placeholder="Tuliskan alasan penolakan pembayaran..."
                    style="width:100%; padding:12px; border:1px solid #ddd; border-radius:7px;"
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <p style="color:red; margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror

                <button type="submit"
                    style="margin-top:10px; padding:12px 20px; background:#c94c4c; color:white; border:0; border-radius:7px; cursor:pointer;">
                    ✕ Tolak Pembayaran
                </button>
            </form>

        </div>

    @else

        <p>
            Status pembayaran:
            <strong>{{ $payment->payment_status }}</strong>
        </p>

        @if($payment->notes)
            <p style="margin-top:10px;">
                Catatan: {{ $payment->notes }}
            </p>
        @endif

    @endif

</section>

@endsection

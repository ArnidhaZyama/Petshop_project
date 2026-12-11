@extends('admin.kategori.layout')

@section('judul', 'Detail Pesanan')

@section('konten')

    @php
        $pesanan = $detailPesanan;
    @endphp

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h2>Detail Pesanan</h2>
                <p>Informasi lengkap transaksi pelanggan.</p>
            </div>

            <a href="{{ route('admin.pesanan.index') }}">
                ← Kembali
            </a>
        </div>

        <div class="detail-pesanan">

            <h3>Informasi Pesanan</h3>

            <p>
                <strong>Nomor Pesanan:</strong>
                {{ $pesanan->order_number }}
            </p>

            <p>
                <strong>Tanggal:</strong>
                {{ $pesanan->created_at?->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($pesanan->status ?? 'Pending') }}
            </p>


            @php
                $pembayaranTerakhir = $pesanan->payments->sortByDesc('id')->first();

                $isMenungguPersetujuanCOD =
                    $pembayaranTerakhir &&
                    $pembayaranTerakhir->payment_method === 'cod' &&
                    $pembayaranTerakhir->payment_status === 'pending' &&
                    $pesanan->status === 'pending';
            @endphp

            {{-- PERSETUJUAN COD --}}
            @if ($isMenungguPersetujuanCOD)
                <div class="cod-admin-card">

                    <div class="cod-admin-heading">
                        <span class="cod-admin-icon">🚚</span>
                        <div>
                            <h3>Persetujuan Pembayaran COD</h3>
                            <p>
                                Customer memilih metode Cash on Delivery.
                                Silakan periksa pesanan sebelum memberikan persetujuan.
                            </p>
                        </div>
                    </div>

                    <div class="cod-admin-info">
                        <div>
                            <span>Metode Pembayaran</span>
                            <strong>Cash on Delivery (COD)</strong>
                        </div>

                        <div>
                            <span>Status Pembayaran</span>
                            <strong>Menunggu Persetujuan</strong>
                        </div>

                        <div>
                            <span>Total Pesanan</span>
                            <strong>
                                Rp{{ number_format($pesanan->total_price, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                    <div class="cod-admin-actions">

                        {{-- SETUJUI COD --}}
                        <form action="{{ route('admin.pesanan.approveCod', $pesanan->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menyetujui pesanan COD ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="cod-btn-approve">
                                ✓ Setujui COD
                            </button>
                        </form>

                        {{-- TOLAK COD --}}
                        <form action="{{ route('admin.pesanan.rejectCod', $pesanan->id) }}" method="POST"
                            class="cod-reject-form" onsubmit="return confirm('Yakin ingin menolak pesanan COD ini?')">
                            @csrf
                            @method('PATCH')

                            <label for="alasan_cod">
                                Alasan Penolakan
                            </label>

                            <textarea name="notes" id="alasan_cod" rows="3" maxlength="1000" placeholder="Tuliskan alasan penolakan COD..."
                                required></textarea>

                            @error('notes')
                                <small class="cod-error">{{ $message }}</small>
                            @enderror

                            <button type="submit" class="cod-btn-reject">
                                ✕ Tolak COD
                            </button>
                        </form>

                    </div>
                </div>
            @endif

            {{-- INFORMASI PENGIRIMAN --}}
            @if (in_array($pesanan->status, ['packed', 'shipped'], true))
                <div style="margin-top:20px; padding:20px; background:#f8faf9; border-radius:10px;">

                    <h3>Informasi Pengiriman</h3>

                    <p style="margin:10px 0;">
                        Pilih akun kurir dan masukkan nomor resi. Kurir akan mengubah status menjadi Dikirim saat paket diambil.
                    </p>

                    <form action="{{ route('admin.pesanan.updateShipping', $pesanan->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        {{-- Pilih Kurir --}}
                        <div style="margin-bottom:15px;">
                            <label for="courier_id" style="display:block; margin-bottom:6px;">
                                Kurir
                            </label>

                            <select id="courier_id" name="courier_id" required
                                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                                <option value="">-- Pilih akun kurir --</option>
                                @foreach ($daftarKurir as $kurir)
                                    <option value="{{ $kurir->id }}"
                                        @selected(old('courier_id', $pesanan->courier_id) == $kurir->id)>
                                        {{ $kurir->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nomor Resi --}}
                        <div style="margin-bottom:15px;">
                            <label for="tracking_number" style="display:block; margin-bottom:6px;">
                                Nomor Resi
                            </label>

                            <input type="text" id="tracking_number" name="tracking_number"
                                value="{{ old('tracking_number', $pesanan->tracking_number) }}"
                                placeholder="Masukkan nomor resi pengiriman" maxlength="100" required
                                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                        </div>

                        <button type="submit" class="tombol-detail">
                            Simpan Informasi Pengiriman
                        </button>

                    </form>

                    @if ($pesanan->courier_name && $pesanan->tracking_number)
                        <p style="margin-top:15px; color:green;">
                            Informasi pengiriman sudah tersimpan.
                        </p>
                    @endif

                </div>
            @endif
            @if (session('success'))
                <div class="pesan sukses">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="pesan gagal">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="pesan gagal">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

           @php
                $statusBerikutnya = $pesanan->status === 'processing' ? 'packed' : null;
            @endphp

            @if ($statusBerikutnya)
                <div style="margin-top:20px; padding:20px; background:#f8faf9; border-radius:10px;">
                    <h3>Update Status Pesanan</h3>

                    <p style="margin:10px 0;">
                        Status berikutnya: <strong>Dikemas</strong>
                    </p>

                    <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="packed">

                        <button type="submit" class="tombol-detail"
                            onclick="return confirm('Yakin ingin mengubah status pesanan?')">
                            Perbarui Status
                        </button>
                    </form>
                </div>
            @elseif ($pesanan->status === 'packed')
                <p style="margin-top:20px; color:#946200;">
                    Pesanan sudah dikemas. Pilih kurir dan simpan nomor resi, lalu kurir akan mengubah status menjadi Dikirim.
                </p>
            @elseif ($pesanan->status === 'shipped')
                <p style="margin-top:20px; color:#946200;">
                    Pesanan sedang diantar kurir. Pelanggan akan mengonfirmasi saat pesanan diterima.
                </p>
            @elseif ($pesanan->status === 'completed')
                <p style="margin-top:20px; color:green;">
                    Pesanan telah selesai.
                </p>
            @elseif ($pesanan->status === 'pending')
                <p style="margin-top:20px; color:#946200;">
                    Pesanan masih menunggu pembayaran atau konfirmasi pembayaran.
                </p>
            @endif


            <hr>

            <h3>Informasi Pelanggan</h3>

            <p>
                <strong>Nama Akun:</strong>
                {{ $pesanan->user?->name ?? '-' }}
            </p>

            <p>
                <strong>Nama Penerima:</strong>
                {{ $pesanan->recipient_name }}
            </p>

            <p>
                <strong>Nomor Telepon:</strong>
                {{ $pesanan->phone }}
            </p>

            <p>
                <strong>Alamat Pengiriman:</strong>
                {{ $pesanan->address }}
            </p>

            <p>
                <strong>Catatan:</strong>
                {{ $pesanan->notes ?: '-' }}
            </p>

            <hr>

            <h3>Produk yang Dipesan</h3>

            <div class="table-wrap">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pesanan->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->product_name }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    Belum ada rincian produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="total-pesanan">
                <strong>Total Pesanan:</strong>

                <h2>
                    Rp{{ number_format($pesanan->total_price, 0, ',', '.') }}
                </h2>
            </div>

        </div>
        @php
            $pembayaranTerakhir = $pesanan->payments->sortByDesc('id')->first();

            $bisaKonfirmasiCOD =
                $pembayaranTerakhir &&
                $pembayaranTerakhir->payment_method === 'cod' &&
                $pembayaranTerakhir->payment_status === 'approved' &&
                $pesanan->status === 'completed';
        @endphp

        @if ($bisaKonfirmasiCOD)
            <div class="cod-payment-confirmation">

                <h4>Konfirmasi Pembayaran COD</h4>

                <p>
                    Pesanan telah selesai. Pastikan uang COD
                    benar-benar sudah diterima sebelum melakukan konfirmasi.
                </p>

                <form action="{{ route('admin.pesanan.confirmCodPayment', $pesanan->id) }}" method="POST"
                    onsubmit="return confirm('Apakah pembayaran COD benar-benar sudah diterima?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn-confirm-cod">
                        Konfirmasi Pembayaran Diterima
                    </button>
                </form>

            </div>
        @endif

    </section>

@endsection

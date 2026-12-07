@extends('customer.layout')

@section('judul', 'Pembayaran Pesanan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('customer/css/pembayaran.css') }}">
@endpush

@section('konten')
    @php
        $statusPembayaran = $payment->payment_status ?? null;

        $labelStatus = [
            'pending' => $payment?->payment_method === 'cod' ? 'Menunggu Persetujuan Admin' : 'Menunggu Pembayaran',

            'waiting_verification' => 'Menunggu Verifikasi Admin',
            'approved' => 'COD Disetujui Admin',
            'rejected' => 'Pembayaran Ditolak',
            'paid' => 'Lunas',
            'failed' => 'Pembayaran Gagal',
            'expired' => 'Pembayaran Kedaluwarsa',
        ];

        $labelMetode = [
            'bank_transfer' => 'Transfer Bank',
            'cod' => 'Cash on Delivery (COD)',
            'gateway' => 'Payment Gateway',
        ];

        $bolehPilihMetode = !$payment || in_array($statusPembayaran, ['pending', 'rejected'], true);

        $metodeCOD = $payment && $payment->payment_method === 'cod';

        $pesanStatusCOD = [
            'pending' => 'Pilihan COD berhasil disimpan. Silakan tunggu persetujuan Admin.',
            'approved' => 'Permintaan COD telah disetujui Admin. Pesanan sedang diproses.',
            'paid' => 'Pembayaran COD telah diterima dan dikonfirmasi. Terima kasih!',
            'rejected' => 'Permintaan COD ditolak Admin. Silakan pilih metode pembayaran lain.',
        ];
    @endphp

    <div class="payment-page">
        <div class="payment-container">

            <div class="payment-heading">
                <div>
                    <span class="payment-eyebrow">PEMBAYARAN PESANAN</span>
                    <h1>Selesaikan Pembayaranmu</h1>
                    <p>Periksa kembali pesanan dan pilih metode pembayaran yang paling sesuai.</p>
                </div>

                <a href="{{ route('customer.pesanan.show', $order->id) }}" class="payment-back">
                    <span aria-hidden="true">←</span> Kembali ke Detail Pesanan
                </a>
            </div>

            @if (session('success'))
                <div class="payment-alert payment-alert-success" role="status">
                    <span class="alert-symbol">✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="payment-alert payment-alert-danger" role="alert">
                    <span class="alert-symbol">!</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="payment-alert payment-alert-danger" role="alert">
                    <span class="alert-symbol">!</span>
                    <div>
                        <strong>Periksa kembali data yang kamu masukkan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="payment-layout">

                <section class="payment-main">

                    {{-- Ringkasan pesanan --}}
                    <div class="payment-card">
                        <div class="payment-card-heading">
                            <div class="heading-icon">🧾</div>
                            <div>
                                <h2>Ringkasan Pesanan</h2>
                                <p>Pastikan detail pesananmu sudah benar.</p>
                            </div>
                        </div>

                        <div class="order-meta">
                            <div>
                                <span>Nomor Pesanan</span>
                                <strong>{{ $order->order_number }}</strong>
                            </div>
                            <div>
                                <span>Tanggal Pesanan</span>
                                <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
                            </div>
                        </div>

                        <div class="payment-product-list">
                            @foreach ($order->items as $item)
                                <div class="payment-product">
                                    <div class="product-description">
                                        <strong>{{ $item->product_name ?? ($item->product->name ?? 'Produk') }}</strong>
                                        <span>{{ $item->quantity }} × Rp
                                            {{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                    <strong class="product-price">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="payment-total">
                            <span>Total Pembayaran</span>
                            <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    {{-- Pilihan metode pembayaran --}}
                    <div class="payment-card">
                        @if ($payment)
                            <div class="saved-payment">
                                <div class="saved-payment-row">
                                    <span>Metode Pembayaran Saat Ini</span>
                                    <strong>
                                        {{ $labelMetode[$payment->payment_method] ?? $payment->payment_method }}
                                    </strong>
                                </div>

                                <div class="saved-payment-row">
                                    <span>Status Pembayaran</span>
                                    <strong class="payment-status status-{{ $statusPembayaran }}">
                                        {{ $labelStatus[$statusPembayaran] ?? ucfirst(str_replace('_', ' ', $statusPembayaran)) }}
                                    </strong>
                                </div>

                                @if ($metodeCOD && isset($pesanStatusCOD[$statusPembayaran]))
                                    <div class="payment-admin-note">
                                        <p>{{ $pesanStatusCOD[$statusPembayaran] }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <div class="payment-card-heading">
                            <div class="heading-icon">💳</div>
                            <div>
                                <h2>Metode Pembayaran</h2>
                                <p>Pilih cara pembayaran untuk pesanan ini.</p>
                            </div>
                        </div>


                        @if ($payment && $statusPembayaran === 'rejected')
                            <div class="payment-rejection-alert">
                                <div class="rejection-heading">
                                    <span class="rejection-icon">!</span>
                                    <div>
                                        <h3>
                                            {{ $payment->payment_method === 'cod' ? 'Permintaan COD Ditolak!' : 'Pembayaran Ditolak!' }}
                                        </h3>
                                        <p>
                                            {{ $payment->payment_method === 'cod'
                                                ? 'Admin belum dapat menyetujui metode pembayaran COD.'
                                                : 'Maaf, bukti pembayaran kamu belum dapat diterima.' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="rejection-reason">
                                    <span>ALASAN PENOLAKAN DARI ADMIN</span>
                                    <p>
                                        {{ $payment->notes ?: 'Admin belum memberikan alasan penolakan.' }}
                                    </p>
                                </div>

                                <div class="rejection-instruction">
                                    <strong>Apa yang harus kamu lakukan?</strong>

                                    @if ($payment->payment_method === 'cod')
                                        <p>
                                            Silakan pilih metode pembayaran lain yang tersedia,
                                            seperti Transfer Bank.
                                        </p>
                                    @else
                                        <p>
                                            Silakan periksa kembali bukti pembayaranmu dan unggah
                                            bukti pembayaran yang benar dan jelas melalui formulir
                                            upload di bawah ini.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endif


                        @if ($bolehPilihMetode)
                            <form action="{{ route('customer.pembayaran.store', $order->id) }}" method="POST">
                                @csrf

                                <div class="payment-methods">
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="bank_transfer"
                                            @checked(old('payment_method', $payment->payment_method ?? '') === 'bank_transfer') required>
                                        <span class="method-radio"></span>
                                        <span class="method-icon">🏦</span>
                                        <span class="method-copy">
                                            <strong>Transfer Bank</strong>
                                            <small>Transfer melalui rekening bank, lalu unggah bukti pembayaran.</small>
                                        </span>
                                        <span class="method-tag">Manual</span>
                                    </label>

                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="cod"
                                            @checked(old('payment_method', $payment->payment_method ?? '') === 'cod') required>
                                        <span class="method-radio"></span>
                                        <span class="method-icon">🚚</span>
                                        <span class="method-copy">
                                            <strong>Cash on Delivery (COD)</strong>
                                            <small>Pembayaran dilakukan ketika pesanan diterima.</small>
                                        </span>
                                    </label>

                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="gateway"
                                            @checked(old('payment_method', $payment->payment_method ?? '') === 'gateway') required>
                                        <span class="method-radio"></span>
                                        <span class="method-icon">🔒</span>
                                        <span class="method-copy">
                                            <strong>Payment Gateway</strong>
                                            <small>Integrasi penyedia pembayaran belum tersedia.</small>
                                        </span>
                                        <span class="method-tag method-tag-muted">Belum aktif</span>
                                    </label>
                                </div>

                                <div class="payment-note">
                                    <strong>Perhatian</strong>
                                    <p>Pastikan metode pembayaran yang dipilih sudah sesuai. Untuk Transfer Bank, bukti
                                        pembayaran perlu diunggah agar dapat diverifikasi oleh Admin.</p>
                                </div>

                                <button type="submit" class="payment-button payment-button-primary">
                                    Simpan Metode Pembayaran <span aria-hidden="true">→</span>
                                </button>
                            </form>
                        @else
                            <div class="saved-payment">
                                <div class="saved-payment-row">
                                    <span>Metode Pembayaran</span>
                                    <strong>{{ $labelMetode[$payment->payment_method] ?? ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</strong>
                                </div>
                                <div class="saved-payment-row">
                                    <span>Status Pembayaran</span>
                                    <strong class="payment-status status-{{ $statusPembayaran }}">
                                        {{ $labelStatus[$statusPembayaran] ?? ucfirst(str_replace('_', ' ', $statusPembayaran)) }}
                                    </strong>
                                </div>
                                @if ($payment->notes)
                                    <div class="payment-admin-note">
                                        <strong>Catatan Admin</strong>
                                        <p>{{ $payment->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Instruksi dan upload bukti transfer --}}
                    @if (
                        $payment &&
                            $payment->payment_method === 'bank_transfer' &&
                            in_array($statusPembayaran, ['pending', 'rejected'], true))
                        <div class="payment-card">
                            <div class="payment-card-heading">
                                <div class="heading-icon">📤</div>
                                <div>
                                    <h2>Upload Bukti Pembayaran</h2>
                                    <p>Unggah bukti transfer agar Admin dapat memverifikasi pembayaranmu.</p>
                                </div>
                            </div>

                            <div class="transfer-instruction">
                                <strong>Petunjuk upload</strong>
                                <ol>
                                    <li>Pastikan transfer dilakukan sesuai nominal tagihan.</li>
                                    <li>Gunakan foto atau screenshot bukti transfer yang jelas.</li>
                                    <li>File yang diterima: JPG, JPEG, atau PNG, maksimal 2 MB.</li>
                                </ol>
                                <p class="transfer-reminder">
                                    Pastikan informasi rekening tujuan sudah kamu peroleh dari informasi resmi Petshop
                                    sebelum melakukan transfer.
                                </p>
                            </div>

                            <form action="{{ route('customer.pembayaran.upload', $order->id) }}" method="POST"
                                enctype="multipart/form-data" class="proof-form">
                                @csrf

                                <label for="proof" class="proof-upload-area">
                                    <span class="upload-icon">↑</span>
                                    <strong>Pilih bukti pembayaran</strong>
                                    <small>Klik untuk memilih file JPG, JPEG, atau PNG</small>
                                    <input id="proof" type="file" name="proof"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                                </label>

                                @error('proof')
                                    <p class="field-error">{{ $message }}</p>
                                @enderror

                                <button type="submit" class="payment-button payment-button-primary">
                                    Upload Bukti Pembayaran <span aria-hidden="true">→</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Bukti yang sudah diunggah --}}
                    @if ($payment && $payment->proof_path)
                        <div class="payment-card">
                            <div class="payment-card-heading">
                                <div class="heading-icon">🖼️</div>
                                <div>
                                    <h2>Bukti Pembayaran</h2>
                                    <p>Bukti transfer yang telah kamu unggah.</p>
                                </div>
                            </div>

                            <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" rel="noopener"
                                class="proof-image-link">
                                <img src="{{ asset('storage/' . $payment->proof_path) }}"
                                    alt="Bukti pembayaran pesanan {{ $order->order_number }}">
                                <span>Lihat gambar ukuran penuh ↗</span>
                            </a>

                            <div class="proof-status">
                                <span>Status Verifikasi</span>
                                <strong class="payment-status status-{{ $statusPembayaran }}">
                                    {{ $labelStatus[$statusPembayaran] ?? ucfirst(str_replace('_', ' ', $statusPembayaran)) }}
                                </strong>
                            </div>
                        </div>
                    @endif

                </section>

                {{-- Sidebar informasi --}}
                <aside class="payment-sidebar">
                    <div class="sidebar-card sidebar-highlight">
                        <div class="sidebar-paw">🐾</div>
                        <h3>Pesanan Sahabat Berbulu</h3>
                        <p>Terima kasih sudah berbelanja. Kami akan membantu memastikan pesananmu diproses dengan baik.</p>
                    </div>

                    <div class="sidebar-card">
                        <h3>Informasi Pembayaran</h3>
                        <div class="help-item">
                            <span>01</span>
                            <p>Pilih metode pembayaran yang tersedia.</p>
                        </div>
                        <div class="help-item">
                            <span>02</span>
                            <p>Untuk transfer bank, unggah bukti pembayaran.</p>
                        </div>
                        <div class="help-item">
                            <span>03</span>
                            <p>Tunggu Admin memeriksa bukti pembayaranmu.</p>
                        </div>
                    </div>

                    <a href="{{ route('customer.pesanan.index') }}" class="sidebar-history-link">
                        Lihat Riwayat Pesanan <span>→</span>
                    </a>
                </aside>

            </div>
        </div>
    </div>
@endsection

@extends('courier.layout')

@section('judul', 'Pesanan Saya')

@section('konten')

    @php
        $daftarTab = [
            'packed'    => 'Tugas Baru',
            'shipped'   => 'Sedang Diantar',
            'completed' => 'Riwayat Pengantaran',
        ];

        $pesanKosong = [
            'packed'    => 'Belum ada tugas baru untukmu.',
            'shipped'   => 'Tidak ada paket yang sedang kamu antar.',
            'completed' => 'Belum ada riwayat pengantaran.',
        ];
    @endphp

    {{-- KARTU STATISTIK --}}
    <section class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
        <article class="stat-card stat-orange">
            <div class="stat-top">
                <span class="stat-icon">📦</span>
                <span class="stat-caption">Perlu diambil</span>
            </div>
            <div class="stat-number">{{ $statistik['packed'] }}</div>
            <div class="stat-bottom"><span>Pesanan berstatus Dikemas</span></div>
        </article>

        <article class="stat-card stat-yellow">
            <div class="stat-top">
                <span class="stat-icon">🛵</span>
                <span class="stat-caption">Sedang diantar</span>
            </div>
            <div class="stat-number">{{ $statistik['shipped'] }}</div>
            <div class="stat-bottom"><span>Paket di tanganmu</span></div>
        </article>

        <article class="stat-card stat-lilac">
            <div class="stat-top">
                <span class="stat-icon">✅</span>
                <span class="stat-caption">Selesai diantar</span>
            </div>
            <div class="stat-number">{{ $statistik['completed'] }}</div>
            <div class="stat-bottom"><span>Total paket selesai</span></div>
        </article>
    </section>

    <section class="panel" style="margin-top:24px;">
        <div class="panel-heading">
            <div>
                <h2>Pesanan Saya</h2>
                <p>Daftar pesanan yang ditugaskan kepadamu.</p>
            </div>
        </div>

        {{-- TAB STATUS --}}
        <div class="aksi" style="margin:0 0 16px;">
            @foreach ($daftarTab as $kode => $nama)
                <a href="{{ route('courier.pesanan.index', ['tab' => $kode]) }}"
                    class="tombol {{ $tab === $kode ? 'utama' : 'sekunder' }}">
                    {{ $nama }} ({{ $statistik[$kode] }})
                </a>
            @endforeach
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('courier.pesanan.index') }}" method="GET" class="pencarian"
            style="margin-bottom:16px;">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="text" name="search" class="input" style="flex:1; min-width:220px;"
                placeholder="Cari nomor pesanan atau nama penerima..." value="{{ $cari }}">
            <button type="submit" class="tombol utama">Cari</button>
            <a href="{{ route('courier.pesanan.index', ['tab' => $tab]) }}"
                class="tombol sekunder">Reset</a>
        </form>

        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Penerima</th>
                        <th>Alamat Pengiriman</th>
                        <th>Pembayaran</th>
                        <th>Resi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $item)
                        @php
                            $pembayaran = $item->payments->sortByDesc('id')->first();
                            $adalahCod  = $pembayaran && $pembayaran->payment_method === 'cod';
                            $codLunas   = $adalahCod && $pembayaran->payment_status === 'paid';
                            $nominalCod = $pembayaran->amount ?? $item->total_price;

                            $pesanWa = 'Halo ' . $item->recipient_name . ', saya '
                                . auth()->user()->name . ', kurir ' . config('petshop.nama')
                                . '. Pesanan ' . $item->order_number
                                . ' sedang saya antar ke alamat Anda. Mohon pastikan ada yang menerima ya. Terima kasih.';
                        @endphp

                        <tr>
                            <td>{{ $pesanan->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $item->order_number }}</strong><br>
                                <small>{{ $item->items->sum('quantity') }} item</small>
                            </td>

                            <td>
                                {{ $item->recipient_name }}<br>
                                <a href="tel:{{ $item->phone }}" class="text-link">{{ $item->phone }}</a>
                            </td>

                            <td style="white-space:normal; min-width:200px; max-width:260px;">
                                {{ $item->address }}
                            </td>

                            <td>
                                @if ($adalahCod && $codLunas)
                                    <span class="status-pill status-green">COD • Lunas</span>
                                @elseif ($adalahCod)
                                    <span class="status-pill status-red">COD • Tagih Rp{{ number_format($nominalCod, 0, ',', '.') }}</span>
                                @elseif ($pembayaran)
                                    <span class="muted-note">Sudah dibayar</span>
                                @else
                                    <span class="muted-note">-</span>
                                @endif
                            </td>

                            <td>{{ $item->tracking_number ?? '-' }}</td>

                            <td>
                                @if ($item->status === 'packed')
                                    <span class="status-pill status-orange">Dikemas</span>
                                @elseif ($item->status === 'shipped')
                                    <span class="status-pill status-blue">Dikirim</span>
                                @else
                                    <span class="status-pill status-green">Selesai</span>
                                @endif
                            </td>

                            <td>
                                <div class="aksi" style="flex-direction:column; align-items:flex-start;">
                                    @if ($item->status === 'packed')
                                        <form action="{{ route('courier.pesanan.pickup', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Ambil paket ini untuk diantar?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="tombol-detail">
                                                Ambil &amp; Antar
                                            </button>
                                        </form>
                                    @endif

                                    @if ($item->status !== 'completed')
                                        <a href="https://wa.me/{{ $item->whatsapp_number }}?text={{ rawurlencode($pesanWa) }}"
                                            target="_blank" rel="noopener" class="tombol sekunder">
                                            💬 WhatsApp
                                        </a>

                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($item->address) }}"
                                            target="_blank" rel="noopener" class="tombol sekunder">
                                            📍 Rute Maps
                                        </a>
                                    @else
                                        <span class="muted-note">Selesai</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                {{ $cari ? 'Tidak ada pesanan yang cocok dengan pencarianmu.' : $pesanKosong[$tab] }}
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
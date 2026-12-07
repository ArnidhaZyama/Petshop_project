<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\StatusPesananNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Menampilkan seluruh pesanan
    public function index()
    {
        $pesanan = Order::latest()->paginate(10);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    // Menampilkan detail satu pesanan
    public function show($id)
    {
        $detailPesanan = Order::with([
            'user',
            'items',
            'payments',
        ])->findOrFail($id);

        return view(
            'admin.pesanan.detail',
            compact('detailPesanan')
        );
    }

    // Menyimpan atau memperbarui informasi pengiriman
    public function updateShipping(Request $request, $id)
    {
        $pesanan = Order::findOrFail($id);

        // Informasi pengiriman hanya dapat diisi saat pesanan sudah dikemas
        // atau sedang dalam proses pengiriman.
        if (! in_array($pesanan->status, ['packed', 'shipped'], true)) {
            return back()->with(
                'error',
                'Informasi pengiriman hanya dapat diisi ketika pesanan berstatus Dikemas atau Dikirim.'
            );
        }

        $data = $request->validate([
            'courier_name'    => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'courier_name.required'    => 'Nama kurir wajib diisi.',
            'courier_name.max'         => 'Nama kurir maksimal 100 karakter.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
            'tracking_number.max'      => 'Nomor resi maksimal 100 karakter.',
        ]);

        $pesanan->update($data);

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Informasi pengiriman berhasil disimpan.');
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => [
                'required',
                'in:packed,shipped,completed',
            ],
        ]);

        $pesanan = Order::findOrFail($id);

        // Aturan perpindahan status agar tidak melompati proses
        $alurStatus = [
            'processing' => 'packed',
            'packed'     => 'shipped',
            'shipped'    => 'completed',
        ];

        $statusSaatIni    = $pesanan->status;
        $statusBerikutnya = $alurStatus[$statusSaatIni] ?? null;

        if ($data['status'] !== $statusBerikutnya) {
            return back()->with(
                'error',
                'Perubahan status tidak sesuai urutan proses pesanan.'
            );
        }

        // Pesanan wajib memiliki nama kurir dan nomor resi sebelum dikirim.
        if ($data['status'] === 'shipped') {
            if (empty($pesanan->courier_name) || empty($pesanan->tracking_number)) {
                return back()->with(
                    'error',
                    'Isi dan simpan nama kurir serta nomor resi terlebih dahulu sebelum mengubah status menjadi Dikirim.'
                );
            }
        }

        $pesanan->update([
            'status' => $data['status'],
        ]);
        $statusNotifikasi = [
            'packed'    => [
                'Pesanan Sedang Dikemas',
                'Pesanan kamu sedang dipersiapkan untuk dikirim.',
            ],
            'shipped'   => [
                'Pesanan Telah Dikirim',
                'Pesanan kamu telah dikirim. Silakan pantau informasi pengiriman.',
            ],
            'completed' => [
                'Pesanan Selesai',
                'Pesanan kamu telah selesai. Terima kasih telah berbelanja!',
            ],
        ];

        [$judul, $pesan] = $statusNotifikasi[$data['status']];

        $this->kirimNotifikasi($pesanan, $judul, $pesan);

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with(
                'success',
                'Status pesanan berhasil diperbarui.'
            );
    }

    // Menyetujui pesanan dengan metode COD
    public function approveCod($id)
    {
        $pesanan = Order::with('payments')->findOrFail($id);

        $pembayaran = $pesanan->payments()
            ->latest('id')
            ->first();

        if (
            ! $pembayaran ||
            $pembayaran->payment_method !== 'cod' ||
            $pembayaran->payment_status !== 'pending' ||
            $pesanan->status !== 'pending'
        ) {
            return back()->with(
                'error',
                'Pesanan ini tidak memenuhi syarat untuk persetujuan COD.'
            );
        }

        DB::transaction(function () use ($pesanan, $pembayaran) {
            $pembayaran->update([
                'payment_status' => 'approved',
                'notes'          => 'Pesanan COD telah disetujui oleh Admin. Pembayaran dilakukan saat barang diterima.',
            ]);
            $this->kirimNotifikasi(
                $pesanan,
                'Pembayaran COD Disetujui',
                'Pembayaran COD kamu telah disetujui Admin. Pesanan mulai diproses.'
            );

            $pesanan->update([
                'status' => 'processing',
            ]);
        });

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Pesanan COD berhasil disetujui dan masuk ke proses pesanan.');
    }

    // Menolak pesanan dengan metode COD
    public function rejectCod(Request $request, $id)
    {
        $data = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan COD wajib diisi.',
            'notes.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $pesanan = Order::with('payments')->findOrFail($id);

        $pembayaran = $pesanan->payments()
            ->latest('id')
            ->first();

        if (
            ! $pembayaran ||
            $pembayaran->payment_method !== 'cod' ||
            $pembayaran->payment_status !== 'pending' ||
            $pesanan->status !== 'pending'
        ) {
            return back()->with(
                'error',
                'Pesanan ini tidak memenuhi syarat untuk penolakan COD.'
            );
        }

        DB::transaction(function () use ($pembayaran, $data) {
            $pembayaran->update([
                'payment_status' => 'rejected',
                'notes'          => $data['notes'],
            ]);

        });
        $this->kirimNotifikasi(
            $pesanan,
            'Pembayaran COD Ditolak',
            'Pembayaran COD kamu ditolak. Alasan: ' . $data['notes'] .
            '. Silakan pilih metode pembayaran lainnya.'
        );

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Pesanan COD berhasil ditolak.');
    }
    public function confirmCodPayment($id)
    {
        $pesanan = Order::findOrFail($id);

        try {
            DB::transaction(function () use ($pesanan) {

                $pesanan = Order::whereKey($pesanan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pembayaran = $pesanan->payments()
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                // Pastikan pembayaran menggunakan COD
                if (
                    ! $pembayaran ||
                    $pembayaran->payment_method !== 'cod'
                ) {
                    throw new \RuntimeException(
                        'Pesanan ini tidak menggunakan metode COD.'
                    );
                }

                // Pastikan COD sudah disetujui Admin
                if ($pembayaran->payment_status !== 'approved') {
                    throw new \RuntimeException(
                        'Pembayaran COD belum disetujui atau sudah diproses.'
                    );
                }

                // Pastikan pesanan sudah selesai
                if ($pesanan->status !== 'completed') {
                    throw new \RuntimeException(
                        'Pembayaran COD hanya dapat dikonfirmasi setelah pesanan selesai.'
                    );
                }

                $catatanLama = $pembayaran->notes;

                $catatanBaru = 'Pembayaran COD telah diterima dan dikonfirmasi oleh Admin pada ' .
                now()->format('d-m-Y H:i');

                $pembayaran->update([
                    'payment_status' => 'paid',
                    'paid_at'        => now(),
                    'notes'          => $catatanLama
                        ? $catatanLama . "\n" . $catatanBaru
                        : $catatanBaru,
                ]);
            });
            $pesanan->refresh();

            $this->kirimNotifikasi(
                $pesanan,
                'Pembayaran COD Berhasil',
                'Pembayaran COD pesanan kamu telah diterima dan dikonfirmasi lunas oleh Admin.'
            );

            return back()->with(
                'success',
                'Pembayaran COD berhasil dikonfirmasi sebagai lunas.'
            );

        } catch (\RuntimeException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    private function kirimNotifikasi(
        Order $pesanan,
        string $judul,
        string $pesan
    ): void {
        $pesanan->loadMissing('user');

        if ($pesanan->user) {
            $pesanan->user->notify(
                new StatusPesananNotification(
                    $judul,
                    $pesan,
                    $pesanan->id,
                    route('customer.pesanan.show', $pesanan->id)
                )
            );
        }
    }

}
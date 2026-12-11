<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Validation\Rule;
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
        // Menampilkan detail satu pesanan
    public function show($id)
    {
        $detailPesanan = Order::with([
            'user',
            'items',
            'payments',
            'courier',
        ])->findOrFail($id);

        $daftarKurir = User::where('role', 'courier')
            ->orderBy('name')
            ->get();

        return view(
            'admin.pesanan.detail',
            compact('detailPesanan', 'daftarKurir')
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
            'courier_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'courier'),
            ],
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'courier_id.required'      => 'Kurir wajib dipilih.',
            'courier_id.exists'        => 'Kurir yang dipilih tidak valid.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
            'tracking_number.max'      => 'Nomor resi maksimal 100 karakter.',
        ]);

        $kurir = User::findOrFail($data['courier_id']);

        $pesanan->update([
            'courier_id'      => $kurir->id,
            'courier_name'    => $kurir->name,
            'tracking_number' => $data['tracking_number'],
        ]);

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Informasi pengiriman berhasil disimpan.');
    }

    // Mengubah status pesanan (Admin hanya sampai Dikemas)
    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', 'in:packed'],
        ]);

        $pesanan = Order::findOrFail($id);

        // Admin hanya memindahkan Diproses -> Dikemas.
        // Dikirim diubah oleh Kurir, Selesai dikonfirmasi oleh Pelanggan.
        if ($pesanan->status !== 'processing') {
            return back()->with(
                'error',
                'Perubahan status tidak sesuai urutan proses pesanan.'
            );
        }

        $pesanan->update([
            'status' => 'packed',
        ]);

        $this->kirimNotifikasi(
            $pesanan,
            'Pesanan Sedang Dikemas',
            'Pesanan kamu sedang dipersiapkan untuk dikirim.'
        );

        return redirect()
            ->route('admin.pesanan.show', $pesanan->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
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
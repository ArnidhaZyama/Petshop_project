<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Menampilkan halaman pembayaran
    public function show(Order $order)
    {
        // Pastikan pesanan milik pelanggan yang login
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);

        $order->load('items');

        $payment = $order->payments()
            ->latest('id')
            ->first();

        return view('customer.pembayaran.index', compact(
            'order',
            'payment'
        ));
    }

    // Menyimpan metode pembayaran yang dipilih

    public function store(Request $request, Order $order)
    {
        // Pastikan pesanan milik Customer yang login
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            404
        );

        $data = $request->validate([
            'payment_method' => [
                'required',
                'in:bank_transfer,cod,gateway',
            ],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
        ]);

        $metode = $data['payment_method'];

        /*
    |--------------------------------------------------------------------------
    | Payment Gateway
    |--------------------------------------------------------------------------
    | Gateway belum dapat digunakan sebelum integrasi Midtrans selesai.
    | Jangan menyimpan pembayaran gateway seolah-olah transaksi sudah dibuat.
    */
        if ($metode === 'gateway') {
            return back()->with(
                'error',
                'Payment Gateway belum dikonfigurasi. Silakan gunakan Transfer Bank atau COD untuk sementara.'
            );
        }

        DB::transaction(function () use ($order, $metode) {

            // Kunci data pesanan agar tidak berubah bersamaan
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa apakah pesanan sudah dibayar
            if ($order->payments()
                ->where('payment_status', 'paid')
                ->exists()) {
                throw new \RuntimeException(
                    'Pesanan ini sudah dibayar.'
                );
            }

            // Jangan mengganti metode ketika bukti sedang diverifikasi
            if ($order->payments()
                ->where('payment_status', 'waiting_verification')
                ->exists()) {
                throw new \RuntimeException(
                    'Bukti pembayaran sedang menunggu verifikasi Admin.'
                );
            }

            // Ambil pembayaran terakhir
            $payment = $order->payments()
                ->latest('id')
                ->lockForUpdate()
                ->first();

            $bolehDigunakanKembali = $payment && in_array(
                $payment->payment_status,
                ['pending', 'rejected'],
                true
            );

            $isiPembayaran = [
                'payment_method'        => $metode,
                'payment_status'        => 'pending',
                'amount'                => $order->total_price,
                'currency'              => 'IDR',
                'provider'              => null,
                'transaction_reference' => null,
                'paid_at'               => null,
                'notes'                 => null,
                'expires_at'            => $metode === 'bank_transfer'
                    ? now()->addDay()
                    : null,
            ];

            if ($bolehDigunakanKembali) {

                // Hapus bukti transfer lama jika metode diganti
                if ($metode !== 'bank_transfer' && $payment->proof_path) {
                    Storage::disk('public')->delete(
                        $payment->proof_path
                    );

                    $isiPembayaran['proof_path'] = null;
                }

                $payment->update($isiPembayaran);

            } else {

                // Buat pembayaran baru
                $order->payments()->create($isiPembayaran);
            }

            /*
        |--------------------------------------------------------------------------
        | Proses COD
        |--------------------------------------------------------------------------
        | Jika Customer memilih COD, pesanan otomatis masuk tahap dikemas.
        */
            if ($metode === 'cod') {
                // Status pesanan tidak diubah.
                // Admin akan memproses persetujuan COD.
            }

            /*
        |--------------------------------------------------------------------------
        | Transfer Bank
        |--------------------------------------------------------------------------
        | Status pesanan tetap pending sampai pembayaran diverifikasi Admin.
        */
        });

        return redirect()
            ->route('customer.pembayaran.show', $order->id)
            ->with(
                'success',
                $metode === 'cod'
                    ? 'Metode COD berhasil dipilih. Silakan tunggu persetujuan Admin sebelum pesanan diproses.'
                    : 'Metode Transfer Bank berhasil disimpan. Silakan lakukan transfer dan unggah bukti pembayaran.'
            );
    }

    // Upload bukti pembayaran transfer
    // Upload atau upload ulang bukti pembayaran transfer
    public function uploadProof(Request $request, Order $order)
    {
        // Pastikan pesanan milik customer yang login
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            404
        );

        // Ambil pembayaran terakhir
        $payment = $order->payments()
            ->latest('id')
            ->first();

        // Pastikan metode pembayaran adalah transfer bank
        if (! $payment || $payment->payment_method !== 'bank_transfer') {
            return back()->with(
                'error',
                'Pesanan ini tidak menggunakan metode transfer bank.'
            );
        }

        // Upload hanya diperbolehkan jika pending atau ditolak
        if (! in_array($payment->payment_status, ['pending', 'rejected'], true)) {
            return back()->with(
                'error',
                'Bukti pembayaran tidak dapat diunggah pada status ini.'
            );
        }

        // Validasi gambar
        $request->validate([
            'proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'proof.required' => 'Silakan pilih gambar bukti pembayaran.',
            'proof.image'    => 'File harus berupa gambar.',
            'proof.mimes'    => 'Format gambar harus JPG, JPEG, atau PNG.',
            'proof.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Simpan file baru
        $pathBaru = $request->file('proof')
            ->store('bukti-pembayaran', 'public');

        // Hapus bukti lama jika customer sedang mengunggah ulang
        if ($payment->proof_path) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        // Perbarui pembayaran yang sama
        $payment->update([
            'proof_path'     => $pathBaru,
            'payment_status' => 'waiting_verification',
            'notes'          => null,
        ]);

        return redirect()
            ->route('customer.pembayaran.show', $order->id)
            ->with(
                'success',
                'Bukti pembayaran berhasil diunggah. Silakan tunggu verifikasi admin.'
            );
    }
}
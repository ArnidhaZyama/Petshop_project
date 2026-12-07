<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Notifications\StatusPesananNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentVerificationController extends Controller
{
    // Menampilkan daftar pembayaran yang menunggu verifikasi
    public function index()
    {
        $payments = Payment::with(['order.user'])
            ->where('payment_status', 'waiting_verification')
            ->latest()
            ->paginate(10);

        return view('admin.pembayaran.index', compact('payments'));
    }

    // Menampilkan detail pembayaran
    public function show($id)
    {
        $payment = Payment::with([
            'order.user',
            'order.items',
        ])->findOrFail($id);

        return view('admin.pembayaran.detail', compact('payment'));
    }

    // Menyetujui pembayaran
    public function approve($id)
    {
        DB::transaction(function () use ($id) {
            $payment = Payment::with('order')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payment->payment_status !== 'waiting_verification') {
                abort(422, 'Pembayaran ini tidak sedang menunggu verifikasi.');
            }

            $payment->update([
                'payment_status' => 'paid',
                'paid_at'        => now(),
                'notes'          => 'Pembayaran telah diverifikasi dan disetujui admin.',
            ]);

            $payment->order->update([
                'status' => 'processing',
            ]);
        });
        $payment = Payment::with('order.user')->findOrFail($id);

        if ($payment->order && $payment->order->user) {
            $payment->order->user->notify(
                new StatusPesananNotification(
                    'Pembayaran Berhasil',
                    'Pembayaran transfer kamu telah diverifikasi dan disetujui oleh Admin. Pesanan mulai diproses.',
                    $payment->order->id,
                    route('customer.pesanan.show', $payment->order->id)
                )
            );
        }
        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    // Menolak pembayaran
    public function reject(Request $request, $id)
    {
        $data = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
            'notes.max'      => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->payment_status !== 'waiting_verification') {
            return back()->with(
                'error',
                'Pembayaran ini tidak sedang menunggu verifikasi.'
            );
        }

        $payment->update([
            'payment_status' => 'rejected',
            'notes'          => $data['notes'],
        ]);
        $payment->load('order.user');

        if ($payment->order && $payment->order->user) {
            $payment->order->user->notify(
                new StatusPesananNotification(
                    'Pembayaran Ditolak',
                    'Pembayaran transfer kamu ditolak. Alasan: ' . $data['notes'] .
                    '. Silakan periksa kembali bukti pembayaran.',
                    $payment->order->id,
                    route('customer.pesanan.show', $payment->order->id)
                )
            );
        }

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
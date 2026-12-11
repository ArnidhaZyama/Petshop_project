<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\StatusPesananNotification;

class OrderController extends Controller
{
    // Daftar pesanan yang ditugaskan kepada kurir yang sedang login
    public function index()
    {
        $pesanan = Order::with('items')
            ->where('courier_id', auth()->id())
            ->whereIn('status', ['packed', 'shipped'])
            ->orderByRaw("FIELD(status, 'packed', 'shipped')")
            ->latest()
            ->paginate(10);

        return view('courier.pesanan.index', compact('pesanan'));
    }

    // Kurir mengambil paket: Dikemas -> Dikirim
    public function pickup($id)
    {
        // Hanya pesanan milik kurir ini yang bisa diproses (selain itu 404)
        $pesanan = Order::where('courier_id', auth()->id())
            ->findOrFail($id);

        if ($pesanan->status !== 'packed') {
            return back()->with(
                'error',
                'Hanya pesanan berstatus Dikemas yang dapat diambil untuk diantar.'
            );
        }

        if (empty($pesanan->tracking_number)) {
            return back()->with(
                'error',
                'Nomor resi belum diisi oleh Admin.'
            );
        }

        $pesanan->update([
            'status' => 'shipped',
        ]);

        $pesanan->loadMissing('user');

        if ($pesanan->user) {
            $pesanan->user->notify(
                new StatusPesananNotification(
                    'Pesanan Telah Dikirim',
                    'Pesanan kamu telah dikirim. Silakan pantau informasi pengiriman.',
                    $pesanan->id,
                    route('customer.pesanan.show', $pesanan->id)
                )
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil diambil dan kini berstatus Dikirim.'
        );
    }
}
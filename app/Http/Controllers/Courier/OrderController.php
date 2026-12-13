<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\StatusPesananNotification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Daftar pesanan yang ditugaskan kepada kurir yang sedang login
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'packed');

        if (! in_array($tab, ['packed', 'shipped', 'completed'], true)) {
            $tab = 'packed';
        }

        $cari = $request->input('search');

        // Jumlah pesanan kurir ini per status (untuk kartu dan tab)
        $milikKurir = Order::where('courier_id', auth()->id());

        $statistik = [
            'packed'    => (clone $milikKurir)->where('status', 'packed')->count(),
            'shipped'   => (clone $milikKurir)->where('status', 'shipped')->count(),
            'completed' => (clone $milikKurir)->where('status', 'completed')->count(),
        ];

        $pesanan = Order::with(['items', 'payments'])
            ->where('courier_id', auth()->id())
            ->where('status', $tab)
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('order_number', 'like', "%{$cari}%")
                        ->orWhere('recipient_name', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('courier.pesanan.index', compact('pesanan', 'tab', 'cari', 'statistik'));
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
                    'Pesanan Sedang Diantar',
                    'Pesanan ' . $pesanan->order_number
                        . ' sedang diantar oleh kurir ' . auth()->user()->name
                        . ' (resi ' . $pesanan->tracking_number . ').',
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
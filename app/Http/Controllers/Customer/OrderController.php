<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Menampilkan riwayat pesanan pelanggan
    // Menampilkan riwayat pesanan pelanggan
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,processing,packed,shipped,completed,cancelled',
        ]);

        $query = Order::with('items')
            ->where('user_id', Auth::id());

        // Filter berdasarkan status pesanan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pesanan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $status = $request->status;

        return view('customer.pesanan.index', compact(
            'pesanan',
            'status'
        ));
    }

    // Menampilkan detail pesanan

    public function show($id)
    {
        $pesanan = Order::with([
            'items.product',
            'payments',
            'reviews',
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.pesanan.show', compact('pesanan'));
    }
    // Konfirmasi bahwa pesanan telah diterima Customer
    public function confirmReceived($id)
    {
        $pesanan = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        // Pastikan pesanan sudah dikirim
        if ($pesanan->status !== 'shipped') {
            return redirect()
                ->route('customer.pesanan.show', $pesanan->id)
                ->with('error', 'Pesanan belum dapat dikonfirmasi.');
        }

        // Ubah status menjadi selesai
        $pesanan->update([
            'status' => 'completed',
        ]);

        return redirect()
            ->route('customer.pesanan.show', $pesanan->id)
            ->with('success', 'Terima kasih! Pesanan berhasil dikonfirmasi telah diterima.');
    }

}
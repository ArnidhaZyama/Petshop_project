<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Menyimpan ulasan baru untuk satu produk pada pesanan yang sudah selesai
    public function store(Request $request, $id)
    {
        // Pesanan harus milik pelanggan yang sedang login (selain itu 404)
        $pesanan = Order::where('user_id', Auth::id())->findOrFail($id);

        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'rating'     => ['required', 'integer', 'between:1,5'],
            'comment'    => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.between'  => 'Rating harus antara 1 sampai 5.',
            'comment.max'     => 'Komentar maksimal 1000 karakter.',
        ]);

        if ($pesanan->status !== 'completed') {
            return $this->kembali($pesanan->id)
                ->with('error', 'Ulasan hanya dapat diberikan setelah pesanan selesai.');
        }

        // Produk harus benar-benar ada di dalam pesanan ini
        $produkAdaDiPesanan = $pesanan->items()
            ->where('product_id', $data['product_id'])
            ->exists();

        if (! $produkAdaDiPesanan) {
            return $this->kembali($pesanan->id)
                ->with('error', 'Produk tidak ditemukan pada pesanan ini.');
        }

        // Satu ulasan per produk per pesanan
        $sudahDiulas = Review::where('user_id', Auth::id())
            ->where('product_id', $data['product_id'])
            ->where('order_id', $pesanan->id)
            ->exists();

        if ($sudahDiulas) {
            return $this->kembali($pesanan->id)
                ->with('error', 'Kamu sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'user_id'    => Auth::id(),
            'product_id' => $data['product_id'],
            'order_id'   => $pesanan->id,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'] ?? null,
        ]);

        return $this->kembali($pesanan->id)
            ->with('success', 'Terima kasih! Ulasanmu berhasil disimpan.');
    }

    // Mengubah ulasan milik pelanggan yang sedang login
    public function update(Request $request, $id)
    {
        $ulasan = Review::where('user_id', Auth::id())->findOrFail($id);

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'rating.between'  => 'Rating harus antara 1 sampai 5.',
            'comment.max'     => 'Komentar maksimal 1000 karakter.',
        ]);

        $ulasan->update([
            'rating'  => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return $this->kembali($ulasan->order_id)
            ->with('success', 'Ulasanmu berhasil diperbarui.');
    }

    private function kembali($orderId)
    {
        return redirect()->route('customer.pesanan.show', $orderId);
    }
}
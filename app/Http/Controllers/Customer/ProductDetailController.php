<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;

class ProductDetailController extends Controller
{
    public function show(Product $product)
    {
        // Hitung stok layak jual (belum kedaluwarsa)
        $stokLayak = (int) ProductBatch::where('product_id', $product->id)
            ->where(function ($query) {
                $query->whereNull('expired_at')
                    ->orWhereDate('expired_at', '>', Carbon::today());
            })
            ->sum('stock_quantity');

        // Muat jumlah dan rata-rata ulasan
        $product->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        // Ambil daftar ulasan terbaru beserta nama user (pagination 5 per halaman)
        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->paginate(5);

        return view('customer.produk.show', compact(
            'product',
            'stokLayak',
            'reviews'
        ));
    }
}
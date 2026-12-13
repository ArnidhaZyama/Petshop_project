<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProductCatalogController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = Carbon::today();

        // Mengambil kategori untuk pilihan filter
        $kategori = Category::orderBy('name')->get();

        // Mengambil produk, stok layak jual, serta rata-rata & jumlah ulasan
        $produk = Product::query()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->addSelect([
                'stok_layak' => ProductBatch::selectRaw(
                    'COALESCE(SUM(stock_quantity), 0)'
                )
                ->whereColumn('product_id', 'products.id')
                ->where(function ($query) use ($hariIni) {
                    $query->whereNull('expired_at')
                        ->orWhereDate('expired_at', '>=', $hariIni);
                })
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('category_id', $request->kategori);
            })
            ->whereHas('category')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('customer.produk.index', compact(
            'produk',
            'kategori'
        ));
    }
}
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil kategori
        $categories = Category::withCount('products')
            ->orderBy('name', 'asc')
            ->get();

        // ID produk yang ingin ditampilkan di Beranda
        $produkPilihan = [1, 2, 3, 4];

        // Mengambil produk pilihan dari database beserta rata-rata & jumlah ulasan
        $products = Product::with('category')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->whereIn('id', $produkPilihan)
            ->whereHas('category')
            ->orderByRaw(
                'FIELD(id, ' . implode(',', $produkPilihan) . ')'
            )
            ->get();

        return view('customer.beranda', compact(
            'categories',
            'products'
        ));
    }
}
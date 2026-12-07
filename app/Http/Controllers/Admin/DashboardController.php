<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', now()->year);

        $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:' . now()->year,
        ]);

        $tahun        = (int) $tahun;
        $jumlahProduk = Product::count();

        $jumlahKategori = Category::count();

        $jumlahPesanan = Order::count();

        $jumlahPelanggan = User::where('role', 'customer')->count();

        // Total nilai seluruh pesanan, bukan hanya yang lunas.
        $nilaiPesanan = Order::sum('total_price');

        // Produk dengan stok 5 atau kurang.
        $jumlahStokMenipis = Product::where('stock', '<=', 5)->count();

        // Persediaan yang kedaluwarsa dalam 30 hari.
        $jumlahSegeraKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>=', Carbon::today())
            ->whereDate('expired_at', '<=', Carbon::today()->addDays(30))
            ->count();

        $pesananTerbaru = Order::latest()
            ->take(6)
            ->get();

        $produkStokMenipis = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        // Mengambil data pesanan berdasarkan bulan pada tahun ini
        $dataGrafik = Order::selectRaw('
        MONTH(created_at) as bulan,
        SUM(total_price) as total_penjualan,
        COUNT(*) as jumlah_pesanan
    ')
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

// Menyiapkan nama bulan
        $namaBulan = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember',
        ];

// Menyiapkan array untuk grafik
        $labelGrafik          = [];
        $penjualanBulanan     = [];
        $jumlahPesananBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $labelGrafik[] = $namaBulan[$i - 1];

            $dataBulan = $dataGrafik->firstWhere('bulan', $i);

            $penjualanBulanan[] = $dataBulan
                ? (float) $dataBulan->total_penjualan
                : 0;

            $jumlahPesananBulanan[] = $dataBulan
                ? (int) $dataBulan->jumlah_pesanan
                : 0;
        }
        $daftarTahun = range(now()->year, 2020);

        return view('admin.dashboard', compact(
            'jumlahProduk',
            'jumlahKategori',
            'jumlahPesanan',
            'jumlahPelanggan',
            'nilaiPesanan',
            'jumlahStokMenipis',
            'jumlahSegeraKedaluwarsa',
            'pesananTerbaru',
            'produkStokMenipis',
            'labelGrafik',
            'penjualanBulanan',
            'jumlahPesananBulanan',
            'tahun',
            'daftarTahun'
        ));
    }
}
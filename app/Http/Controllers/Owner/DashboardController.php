<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:' . now()->year,
        ]);

        $tahun = (int) $request->input('tahun', now()->year);

        // Pesanan yang sudah selesai pada tahun yang dipilih
        $pesananSelesai = Order::where('status', 'completed')
            ->whereYear('created_at', $tahun);

        $jumlahPesanan   = (clone $pesananSelesai)->count();
        $totalPenjualan  = (clone $pesananSelesai)->sum('total_price');
        $rataRataPesanan = $jumlahPesanan > 0
            ? $totalPenjualan / $jumlahPesanan
            : 0;

        // Item dari pesanan selesai pada tahun yang dipilih
        $itemTerjual = OrderItem::whereHas('order', function ($query) use ($tahun) {
            $query->where('status', 'completed')
                ->whereYear('created_at', $tahun);
        });

        $jumlahProdukTerjual = (clone $itemTerjual)->sum('quantity');

        $produkTerlaris = (clone $itemTerjual)
            ->selectRaw('product_name, SUM(quantity) as total_terjual, SUM(quantity * price) as total_pendapatan')
            ->groupBy('product_name')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Penjualan per bulan
        $dataBulanan = Order::selectRaw('
                MONTH(created_at) as bulan,
                COUNT(*) as jumlah_pesanan,
                SUM(total_price) as total_penjualan
            ')
            ->where('status', 'completed')
            ->whereYear('created_at', $tahun)
            ->groupByRaw('MONTH(created_at)')
            ->get()
            ->keyBy('bulan');

        $namaBulan = [
            'Januari', 'Februari', 'Maret',
            'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember',
        ];

        $laporanBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $baris = $dataBulanan->get($i);

            $laporanBulanan[] = [
                'bulan'  => $namaBulan[$i - 1],
                'jumlah' => (int) ($baris->jumlah_pesanan ?? 0),
                'total'  => (float) ($baris->total_penjualan ?? 0),
            ];
        }

        $daftarTahun = range(now()->year, 2020);

        return view('owner.dashboard', compact(
            'tahun',
            'daftarTahun',
            'jumlahPesanan',
            'totalPenjualan',
            'rataRataPesanan',
            'jumlahProdukTerjual',
            'produkTerlaris',
            'laporanBulanan'
        ));
    }
}
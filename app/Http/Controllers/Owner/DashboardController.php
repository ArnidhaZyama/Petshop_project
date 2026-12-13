<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private array $namaBulan = [
        'Januari', 'Februari', 'Maret',
        'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September',
        'Oktober', 'November', 'Desember',
    ];

    // Syarat periode: pesanan selesai pada tahun (dan bulan, jika dipilih)
    private function buatPeriode(int $tahun, ?int $bulan): \Closure
    {
        return function ($query) use ($tahun, $bulan) {
            $query->where('status', 'completed')
                ->whereYear('created_at', $tahun)
                ->when($bulan, function ($q) use ($bulan) {
                    $q->whereMonth('created_at', $bulan);
                });
        };
    }

    public function index(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:' . now()->year,
            'bulan' => 'nullable|integer|between:1,12',
        ]);

        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;

        $labelPeriode = $bulan
            ? $this->namaBulan[$bulan - 1] . ' ' . $tahun
            : 'tahun ' . $tahun;

        // Syarat periode: pesanan selesai pada tahun (dan bulan, jika dipilih)
            $periode = $this->buatPeriode($tahun, $bulan);

        // Kartu ringkasan
        $pesananSelesai = Order::where($periode);

        $jumlahPesanan   = (clone $pesananSelesai)->count();
        $totalPenjualan  = (clone $pesananSelesai)->sum('total_price');
        $rataRataPesanan = $jumlahPesanan > 0
            ? $totalPenjualan / $jumlahPesanan
            : 0;

        // Item dari pesanan selesai pada periode yang dipilih
        $itemTerjual = OrderItem::whereHas('order', $periode);

        $jumlahProdukTerjual = (clone $itemTerjual)->sum('quantity');

        $produkTerlaris = (clone $itemTerjual)
            ->selectRaw('product_name, SUM(quantity) as total_terjual, SUM(quantity * price) as total_pendapatan')
            ->groupBy('product_name')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Rincian transaksi selesai (dengan pagination)
        $transaksi = Order::with(['user', 'courier'])
            ->where($periode)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Penjualan per bulan (selalu satu tahun penuh)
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

        $laporanBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $baris = $dataBulanan->get($i);

            $laporanBulanan[] = [
                'bulan'  => $this->namaBulan[$i - 1],
                'jumlah' => (int) ($baris->jumlah_pesanan ?? 0),
                'total'  => (float) ($baris->total_penjualan ?? 0),
            ];
        }

        $daftarTahun = range(now()->year, 2020);
        $namaBulan   = $this->namaBulan;

        return view('owner.dashboard', compact(
            'tahun',
            'bulan',
            'labelPeriode',
            'namaBulan',
            'daftarTahun',
            'jumlahPesanan',
            'totalPenjualan',
            'rataRataPesanan',
            'jumlahProdukTerjual',
            'produkTerlaris',
            'transaksi',
            'laporanBulanan'
        ));
    }
    
    // Export CSV rincian transaksi selesai pada periode yang dipilih
    public function exportCsv(Request $request)
    {
        $request->validate([
            'tahun' => 'nullable|integer|min:2020|max:' . now()->year,
            'bulan' => 'nullable|integer|between:1,12',
        ]);

        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;

        $labelPeriode = $bulan
            ? $this->namaBulan[$bulan - 1] . ' ' . $tahun
            : 'Tahun ' . $tahun;

        $transaksi = Order::with(['user', 'courier'])
            ->where($this->buatPeriode($tahun, $bulan))
            ->orderBy('created_at')
            ->get();

        $namaFile = 'laporan-penjualan-' . $tahun
            . ($bulan ? '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) : '')
            . '.csv';

        return response()->streamDownload(function () use ($transaksi, $labelPeriode) {
            $file = fopen('php://output', 'w');

            // BOM agar Excel membaca huruf UTF-8 dengan benar
            fwrite($file, "\xEF\xBB\xBF");

            // Titik koma dipakai sebagai pemisah agar terbuka rapi di Excel versi Indonesia
            $tulis = fn (array $baris) => fputcsv($file, $baris, ';', '"', '\\');

            // Mencegah teks diawali = + - @ dibaca sebagai rumus oleh Excel
            $aman = fn ($nilai) => is_string($nilai) && preg_match('/^[=+\-@]/', $nilai)
                ? "'" . $nilai
                : $nilai;

            $tulis(['Laporan Penjualan ' . config('petshop.nama')]);
            $tulis(['Periode', $labelPeriode]);
            fwrite($file, "\n");

            $tulis(['No. Pesanan', 'Tanggal Pesanan', 'Pelanggan', 'Kurir', 'Total Belanja']);

            foreach ($transaksi as $item) {
                $tulis([
                    $aman($item->order_number),
                    $item->created_at->format('d-m-Y H:i'),
                    $aman($item->user->name ?? $item->recipient_name),
                    $aman($item->courier->name ?? $item->courier_name ?? '-'),
                    $item->total_price,
                ]);
            }

            $tulis(['', '', '', 'Total', $transaksi->sum('total_price')]);

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
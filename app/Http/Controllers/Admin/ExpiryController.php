<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductBatch;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpiryController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = Carbon::today();
        $batasTanggal = Carbon::today()->addDays(30);

        // Ringkasan dihitung berdasarkan jumlah UNIT stok, bukan jumlah batch.
        $jumlahKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '<', $hariIni)
            ->sum('stock_quantity');

        $jumlahSegeraKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>=', $hariIni)
            ->whereDate('expired_at', '<=', $batasTanggal)
            ->sum('stock_quantity');

        $jumlahAman = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>', $batasTanggal)
            ->sum('stock_quantity');

        $jumlahBelumDiatur = ProductBatch::whereNull('expired_at')
            ->sum('stock_quantity');

        // Jumlah batch untuk informasi tambahan.
        $totalBatchKedaluwarsa = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '<', $hariIni)->count();
        $totalBatchSegera = ProductBatch::whereNotNull('expired_at')
            ->whereDate('expired_at', '>=', $hariIni)
            ->whereDate('expired_at', '<=', $batasTanggal)->count();

        $persediaan = ProductBatch::with('product')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('batch_code', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($produk) use ($search) {
                            $produk->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request, $hariIni, $batasTanggal) {
                switch ($request->status) {
                    case 'expired':
                        $query->whereNotNull('expired_at')
                            ->whereDate('expired_at', '<', $hariIni);
                        break;
                    case 'soon':
                        $query->whereNotNull('expired_at')
                            ->whereDate('expired_at', '>=', $hariIni)
                            ->whereDate('expired_at', '<=', $batasTanggal);
                        break;
                    case 'safe':
                        $query->whereNotNull('expired_at')
                            ->whereDate('expired_at', '>', $batasTanggal);
                        break;
                    case 'unset':
                        $query->whereNull('expired_at');
                        break;
                }
            })
            ->orderByRaw('expired_at IS NULL')
            ->orderBy('expired_at')
            ->orderBy('batch_code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kedaluwarsa.index', compact(
            'persediaan',
            'jumlahKedaluwarsa',
            'jumlahSegeraKedaluwarsa',
            'jumlahAman',
            'jumlahBelumDiatur',
            'totalBatchKedaluwarsa',
            'totalBatchSegera'
        ));
    }
}
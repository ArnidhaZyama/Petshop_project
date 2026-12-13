<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Daftar akun pelanggan (baca saja)
    public function index(Request $request)
    {
        $cari = $request->input('search');

        $pelanggan = User::where('role', 'customer')
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->withCount([
                'orders as jumlah_pesanan_selesai' => fn ($q) => $q->where('status', 'completed'),
            ])
            ->withSum(
                ['orders as total_belanja' => fn ($q) => $q->where('status', 'completed')],
                'total_price'
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('owner.customers.index', compact('pelanggan', 'cari'));
    }
}
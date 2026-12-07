<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    // Menampilkan semua alamat pelanggan
    public function index()
    {
        $alamat = Address::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.alamat.index', compact('alamat'));
    }

    // Menampilkan form tambah alamat
    public function create()
    {
        return view('customer.alamat.create');
    }

    // Menyimpan alamat baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'full_address' => ['required', 'string'],
        ]);

        $data['user_id'] = Auth::id();

        DB::transaction(function () use ($data, $request) {
            $jumlahAlamat = Address::where('user_id', Auth::id())->count();

            // Alamat pertama otomatis menjadi alamat utama
            $data['is_default'] = $jumlahAlamat === 0
                || $request->boolean('is_default');

            if ($data['is_default']) {
                Address::where('user_id', Auth::id())
                    ->update(['is_default' => false]);
            }

            Address::create($data);
        });

        return redirect()->route('customer.alamat.index')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    // Menampilkan form edit alamat
    public function edit(Address $alamat)
    {
        abort_unless($alamat->user_id === Auth::id(), 404);

        return view('customer.alamat.edit', compact('alamat'));
    }

    // Memperbarui alamat
    public function update(Request $request, Address $alamat)
    {
        abort_unless($alamat->user_id === Auth::id(), 404);

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'full_address' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($data, $alamat, $request) {
            if ($request->boolean('is_default')) {
                Address::where('user_id', Auth::id())
                    ->update(['is_default' => false]);

                $data['is_default'] = true;
            }

            $alamat->update($data);
        });

        return redirect()->route('customer.alamat.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    // Menjadikan alamat sebagai alamat utama
    public function setDefault(Address $alamat)
    {
        abort_unless($alamat->user_id === Auth::id(), 404);

        DB::transaction(function () use ($alamat) {
            Address::where('user_id', Auth::id())
                ->update(['is_default' => false]);

            $alamat->update(['is_default' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diperbarui.');
    }

    // Menghapus alamat
    public function destroy(Address $alamat)
    {
        abort_unless($alamat->user_id === Auth::id(), 404);

        $alamat->delete();

        return back()->with('success', 'Alamat berhasil dihapus.');
    }
}
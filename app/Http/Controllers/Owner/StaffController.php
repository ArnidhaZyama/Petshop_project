<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    // Peran yang boleh dikelola Owner lewat halaman ini
    private const PERAN_STAF = ['admin', 'courier'];

    // Daftar akun Admin dan Kurir
    public function index(Request $request)
    {
        $cari = $request->input('search');

        $staf = User::whereIn('role', self::PERAN_STAF)
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('name', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->withCount([
                'deliveries as jumlah_dikemas' => fn ($q) => $q->where('status', 'packed'),
                'deliveries as jumlah_diantar' => fn ($q) => $q->where('status', 'shipped'),
                'deliveries as jumlah_selesai' => fn ($q) => $q->where('status', 'completed'),
            ])
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('owner.staff.index', compact('staf', 'cari'));
    }

    public function create()
    {
        return view('owner.staff.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        return redirect()
            ->route('owner.staff.index')
            ->with('success', 'Akun staf berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        $this->pastikanStaf($staff);

        return view('owner.staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $this->pastikanStaf($staff);

        $data = $request->validate($this->aturan($staff), $this->pesan());

        $staff->fill([
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => $data['role'],
        ]);

        // Password hanya diganti jika kolomnya diisi
        if (!empty($data['password'])) {
            $staff->password = Hash::make($data['password']);
        }

        $staff->save();

        return redirect()
            ->route('owner.staff.index')
            ->with('success', 'Akun staf berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        $this->pastikanStaf($staff);

        if ($staff->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (
            $staff->role === 'courier'
            && $staff->deliveries()->whereIn('status', ['packed', 'shipped'])->exists()
        ) {
            return back()->with(
                'error',
                'Kurir masih memiliki pesanan aktif (Dikemas atau Dikirim), sehingga tidak dapat dihapus.'
            );
        }

        if ($staff->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Akun Admin terakhir tidak dapat dihapus.');
        }

        $staff->delete();

        return redirect()
            ->route('owner.staff.index')
            ->with('success', 'Akun staf berhasil dihapus.');
    }

    // Halaman ini hanya boleh mengelola akun Admin dan Kurir
    private function pastikanStaf(User $user): void
    {
        abort_unless(in_array($user->role, self::PERAN_STAF, true), 404);
    }

    private function aturan(?User $staff = null): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff?->id),
            ],
            'role'     => ['required', Rule::in(self::PERAN_STAF)],
            'password' => $staff
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function pesan(): array
    {
        return [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan akun lain.',
            'role.required'      => 'Peran wajib dipilih.',
            'role.in'            => 'Peran tidak valid.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
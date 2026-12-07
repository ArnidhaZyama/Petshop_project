<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Menampilkan seluruh notifikasi pelanggan
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notifications = $user
            ->notifications()
            ->latest()
            ->paginate(10);

        return view(
            'customer.notifikasi.index',
            compact('notifications')
        );
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function markAsRead($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notification = $user
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        $url = $notification->data['url'] ?? route('customer.notifikasi.index');

        return redirect($url);
    }

    // Menandai seluruh notifikasi sebagai sudah dibaca
    public function markAllAsRead()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->unreadNotifications()->update([
            'read_at' => now(),
        ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
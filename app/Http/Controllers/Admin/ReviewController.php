<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Menampilkan daftar seluruh ulasan pelanggan
    public function index(Request $request)
    {
        $pencarian = $request->input('search');
        $rating = $request->input('rating');

        $reviews = Review::with(['user', 'product', 'order'])
            ->when($pencarian, function ($query, $pencarian) {
                $query->where(function ($subQuery) use ($pencarian) {
                    $subQuery->where('comment', 'like', "%{$pencarian}%")
                        ->orWhereHas('user', function ($u) use ($pencarian) {
                            $u->where('name', 'like', "%{$pencarian}%");
                        })
                        ->orWhereHas('product', function ($p) use ($pencarian) {
                            $p->where('name', 'like', "%{$pencarian}%");
                        });
                });
            })
            ->when($rating, function ($query, $rating) {
                $query->where('rating', (int) $rating);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.ulasan.index', compact(
            'reviews',
            'pencarian',
            'rating'
        ));
    }

    // Menghapus ulasan yang tidak pantas
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()
            ->route('admin.ulasan.index')
            ->with('success', 'Ulasan pelanggan berhasil dihapus.');
    }
}
<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Menghitung stok persediaan yang masih layak jual
    private function hitungStokLayak(int $productId): int
    {
        return (int) ProductBatch::where('product_id', $productId)
            ->where(function ($query) {
                $query->whereNull('expired_at')
                    ->orWhereDate('expired_at', '>=', Carbon::today());
            })
            ->sum('stock_quantity');
    }

    // Menampilkan keranjang pelanggan
    public function index()
    {
        $keranjang = Cart::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalBelanja = $keranjang->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('customer.keranjang.index', compact(
            'keranjang',
            'totalBelanja'
        ));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        $stokLayak = $this->hitungStokLayak($product->id);

        if ($stokLayak < 1) {
            return back()->with('error', 'Produk sedang tidak tersedia.');
        }

        try {
            DB::transaction(function () use ($data, $product, $stokLayak) {

                $item = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                $jumlahBaru = $data['quantity']
                     + ($item ? $item->quantity : 0);

                if ($jumlahBaru > $stokLayak) {
                    throw new \RuntimeException(
                        'Jumlah pembelian melebihi stok yang tersedia.'
                    );
                }

                if ($item) {
                    $item->increment('quantity', $data['quantity']);
                } else {
                    Cart::create([
                        'user_id'    => Auth::id(),
                        'product_id' => $product->id,
                        'quantity'   => $data['quantity'],
                    ]);
                }
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('customer.keranjang.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Memperbarui jumlah produk
    public function update(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === Auth::id(), 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $stokLayak = $this->hitungStokLayak($cart->product_id);

        if ($data['quantity'] > $stokLayak) {
            return back()->with(
                'error',
                'Jumlah pembelian melebihi stok yang tersedia.'
            );
        }

        $cart->update([
            'quantity' => $data['quantity'],
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy(Cart $cart)
    {
        abort_unless($cart->user_id === Auth::id(), 404);

        $cart->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
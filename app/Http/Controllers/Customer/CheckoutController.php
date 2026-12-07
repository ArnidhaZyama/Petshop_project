<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductBatch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $keranjang = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()
                ->route('customer.keranjang.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $alamat = Address::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        if ($alamat->isEmpty()) {
            return redirect()
                ->route('customer.alamat.create')
                ->with('error', 'Silakan tambahkan alamat pengiriman terlebih dahulu.');
        }

        $totalBelanja = $keranjang->sum(function ($item) {
            return (int) $item->product->price * $item->quantity;
        });

        return view('customer.checkout.index', compact(
            'keranjang',
            'alamat',
            'totalBelanja'
        ));
    }

    // Memproses checkout dan membuat pesanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id' => ['required', 'integer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Pastikan alamat benar-benar milik pelanggan yang login
        $alamat = Address::where('id', $data['address_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        try {
            $order = DB::transaction(function () use ($data, $alamat) {

                // Mengunci data keranjang selama proses checkout
                $keranjang = Cart::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->get();

                if ($keranjang->isEmpty()) {
                    throw new \RuntimeException(
                        'Keranjang belanja masih kosong.'
                    );
                }

                $totalBelanja = 0;
                $detailPesanan = [];

                // Periksa produk dan stok sebelum membuat pesanan
                foreach ($keranjang as $item) {

                    $produk = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $stokPersediaan = ProductBatch::where(
                        'product_id',
                        $produk->id
                    )
                        ->where(function ($query) {
                            $query->whereNull('expired_at')
                                ->orWhereDate(
                                    'expired_at',
                                    '>=',
                                    Carbon::today()
                                );
                        })
                        ->sum('stock_quantity');

                    if ($item->quantity > $stokPersediaan) {
                        throw new \RuntimeException(
                            'Stok produk ' . $produk->name .
                            ' tidak mencukupi. Silakan perbarui keranjang.'
                        );
                    }

                    $harga = (int) $produk->price;
                    $subtotal = $harga * $item->quantity;

                    $totalBelanja += $subtotal;

                    $detailPesanan[] = [
                        'product_id' => $produk->id,
                        'product_name' => $produk->name,
                        'price' => $harga,
                        'quantity' => $item->quantity,
                    ];
                }

                // Membuat data pesanan
                $pesanan = Order::create([
                    'user_id' => Auth::id(),
                    'order_number' => 'ORD-' .
                        now()->format('YmdHis') . '-' .
                        strtoupper(Str::random(5)),
                    'total_price' => $totalBelanja,
                    'status' => 'pending',
                    'recipient_name' => $alamat->recipient_name,
                    'phone' => $alamat->phone,
                    'address' => $alamat->full_address . ', ' .
                        $alamat->district . ', ' .
                        $alamat->city . ', ' .
                        $alamat->province . ' ' .
                        $alamat->postal_code,
                    'notes' => $data['notes'] ?? null,
                ]);

                // Menyimpan detail produk pesanan
                foreach ($detailPesanan as $detail) {

                    OrderItem::create([
                        'order_id' => $pesanan->id,
                        'product_id' => $detail['product_id'],
                        'product_name' => $detail['product_name'],
                        'price' => $detail['price'],
                        'quantity' => $detail['quantity'],
                    ]);

                    // Mengurangi stok dari persediaan yang belum kedaluwarsa.
                    // Persediaan dengan tanggal kedaluwarsa terdekat digunakan dahulu.
                    $sisa = $detail['quantity'];

                    $persediaan = ProductBatch::where(
                        'product_id',
                        $detail['product_id']
                    )
                        ->where('stock_quantity', '>', 0)
                        ->where(function ($query) {
                            $query->whereNull('expired_at')
                                ->orWhereDate(
                                    'expired_at',
                                    '>=',
                                    Carbon::today()
                                );
                        })
                        ->orderByRaw('expired_at IS NULL')
                        ->orderBy('expired_at')
                        ->lockForUpdate()
                        ->get();

                    foreach ($persediaan as $batch) {
                        if ($sisa <= 0) {
                            break;
                        }

                        $diambil = min(
                            $sisa,
                            $batch->stock_quantity
                        );

                        $batch->decrement('stock_quantity', $diambil);

                        $sisa -= $diambil;
                    }

                    if ($sisa > 0) {
                        throw new \RuntimeException(
                            'Stok persediaan berubah. Silakan coba checkout kembali.'
                        );
                    }

                    // Menyamakan stok produk dengan total stok persediaan
                    $stokTerbaru = ProductBatch::where(
                        'product_id',
                        $detail['product_id']
                    )->sum('stock_quantity');

                    Product::where('id', $detail['product_id'])
                        ->update(['stock' => $stokTerbaru]);
                }

                // Kosongkan keranjang setelah pesanan berhasil dibuat
                Cart::where('user_id', Auth::id())->delete();

                return $pesanan;
            });

            return redirect()
                ->route('customer.checkout.success', $order->id)
                ->with('success', 'Pesanan berhasil dibuat.');

        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Menampilkan konfirmasi pesanan berhasil
    public function success(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 404);

        $order->load('items');

        return view('customer.checkout.success', compact('order'));
    }
}
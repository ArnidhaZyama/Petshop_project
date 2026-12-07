<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductBatchController extends Controller
{
    // Menampilkan seluruh batch produk
    public function index(Request $request)
    {
        $pencarian = $request->input('search');

        $batches = ProductBatch::with('product')
            ->when($pencarian, function ($query, $pencarian) {
                $query->where('batch_code', 'like', "%{$pencarian}%")
                    ->orWhereHas('product', function ($produk) use ($pencarian) {
                        $produk->where('name', 'like', "%{$pencarian}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.batch.index', compact(
            'batches',
            'pencarian'
        ));
    }

    // Form tambah batch
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('admin.batch.create', compact('products'));
    }

    // Menyimpan batch baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'batch_code' => ['nullable', 'string', 'max:255'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'received_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date', 'after_or_equal:received_at'],
        ]);

        DB::transaction(function () use ($data) {
            ProductBatch::create($data);

            $this->perbaruiTotalStok($data['product_id']);
        });

        return redirect()
            ->route('admin.batch.index')
            ->with('success', 'Batch produk berhasil ditambahkan.');
    }

    // Form edit batch
    public function edit(ProductBatch $batch)
    {
        $products = Product::orderBy('name')->get();

        return view('admin.batch.edit', compact(
            'batch',
            'products'
        ));
    }

    // Memperbarui batch
    public function update(Request $request, ProductBatch $batch)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'batch_code' => ['nullable', 'string', 'max:255'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'received_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date', 'after_or_equal:received_at'],
        ]);

        $stokLamaProduct = $batch->product_id;

        DB::transaction(function () use ($data, $batch, $stokLamaProduct) {
            $batch->update($data);

            $this->perbaruiTotalStok($stokLamaProduct);
            $this->perbaruiTotalStok($data['product_id']);
        });

        return redirect()
            ->route('admin.batch.index')
            ->with('success', 'Batch produk berhasil diperbarui.');
    }

    // Menghapus batch
    public function destroy(ProductBatch $batch)
    {
        $productId = $batch->product_id;

        DB::transaction(function () use ($batch, $productId) {
            $batch->delete();

            $this->perbaruiTotalStok($productId);
        });

        return redirect()
            ->route('admin.batch.index')
            ->with('success', 'Batch produk berhasil dihapus.');
    }

    // Menyamakan stok produk dengan total seluruh stok batch
    private function perbaruiTotalStok(int $productId): void
    {
        $totalStok = ProductBatch::where('product_id', $productId)
            ->sum('stock_quantity');

        Product::where('id', $productId)
            ->update(['stock' => $totalStok]);
    }
}
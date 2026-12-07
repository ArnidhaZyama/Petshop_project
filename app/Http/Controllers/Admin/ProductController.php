<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $pencarian = $request->input('search');

        $products = Product::with('category')
            ->when($pencarian, function ($query, $pencarian) {
                $query->where(function ($subQuery) use ($pencarian) {
                    $subQuery->where('name', 'like', "%{$pencarian}%")
                        ->orWhere('slug', 'like', "%{$pencarian}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.produk.index', compact(
            'products',
            'pencarian'
        ));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.produk.create', compact('categories'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambar = null;

        if ($request->hasFile('image')) {
            $gambar = $request->file('image')->store('produk', 'public');
        }

        Product::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $this->buatSlug($data['name']),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $gambar,
        ]);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.produk.edit', compact(
            'product',
            'categories'
        ));
    }

    // Memperbarui produk
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'name')->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')
                ->store('produk', 'public');
        }

        $product->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $this->buatSlug($data['name'], $product->id),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'] ?? $product->image,
        ]);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Membuat slug otomatis
    private function buatSlug(string $nama, ?int $id = null): string
    {
        $slugDasar = Str::slug($nama);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            Product::where('slug', $slug)
                ->when($id, function ($query, $id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}
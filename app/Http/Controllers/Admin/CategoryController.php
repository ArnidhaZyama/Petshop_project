<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index(Request $request)
    {
        $pencarian = $request->input('search');

        $categories = Category::withCount('products')
            ->when($pencarian, function ($query, $pencarian) {
                $query->where('name', 'like', "%{$pencarian}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact(
            'categories',
            'pencarian'
        ));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => $this->buatSlug($data['name']),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(Category $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $kategori)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($kategori->id),
            ],
        ]);

        $kategori->update([
            'name' => $data['name'],
            'slug' => $this->buatSlug($data['name'], $kategori->id),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Category $kategori)
    {
        if ($kategori->products()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    // Membuat slug otomatis
    private function buatSlug(string $nama, ?int $id = null): string
    {
        $slugDasar = Str::slug($nama);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            Category::where('slug', $slug)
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
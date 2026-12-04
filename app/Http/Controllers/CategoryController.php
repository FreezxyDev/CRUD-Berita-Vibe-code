<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import untuk membuat slug

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori.
     */
    public function index(Request $request)
    {
        // Ambil query search dari request
        $search = $request->get('search');
        
        // Query dengan kondisi search
        $categories = Category::query()
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Biar pagination tetap bawa parameter search
        
        return view('categories.index', compact('categories'));
    }
    /**
     * Tampilkan form untuk membuat kategori baru.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Simpan kategori baru di database.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        // 2. Buat Kategori
        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']), // Otomatis buat slug
        ]);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Tampilkan form untuk mengedit kategori tertentu.
     */
    public function edit(Category $category)
    {
        // Laravel otomatis menemukan kategori berdasarkan ID dari route model binding
        return view('categories.edit', compact('category'));
    }

    /**
     * Perbarui kategori tertentu di database.
     */
    public function update(Request $request, Category $category)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            // Pastikan unique name mengabaikan kategori saat ini (ID)
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
        ]);

        // 2. Perbarui Kategori
        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        // 3. Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Hapus kategori tertentu dari database.
     */
    public function destroy(Category $category)
    {
        // 1. Hapus Kategori
        $category->delete();
        
        // 2. Redirect dengan pesan sukses
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
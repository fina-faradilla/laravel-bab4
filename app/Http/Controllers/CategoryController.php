<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // Menampilkan semua kategori
    public function index(): View
    {
        $categories = Category::latest()->get();

        return view('categories.index', compact('categories'));
    }

    // Form tambah kategori
    public function create(): View
    {
        return view('categories.create');
    }

    // Simpan kategori baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|unique:categories,name|max:255',
            'slug' => 'required|unique:categories,slug|max:255',
            'description' => 'nullable',
            'is_active' => 'nullable|boolean',
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Detail kategori
    public function show(Category $category): View
    {
        return view('categories.show', compact('category'));
    }

    // Form edit kategori
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // Update kategori
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
            'slug' => 'required|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable',
            'is_active' => 'nullable|boolean',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Hapus kategori
    public function destroy(Category $category)
{
    // Cek apakah masih ada produk aktif
    if ($category->products()->where('status', 'active')->exists()) {
        return redirect()
            ->route('categories.index')
            ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk aktif.');
    }

    // Hapus semua produk yang tersisa (inactive/draft)
    $category->products()->forceDelete();

    // Hapus kategori
    $category->delete();

    return redirect()
        ->route('categories.index')
        ->with('success', 'Kategori berhasil dihapus.');
}
}
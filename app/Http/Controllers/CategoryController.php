<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'code' => 'nullable|string|max:50',
        ]);

        Category::create($request->only('name', 'code', 'description'));

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
      // ====== TAMBAHAN UNTUK EDIT ======

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,'.$category->id,
            'code'        => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // Cek apakah kategori masih digunakan oleh barang
        $itemCount = $category->items()->count();
        
        if ($itemCount > 0) {
            // Update semua barang yang menggunakan kategori ini ke kategori "Uncategorized" atau NULL
            $category->items()->update(['category_id' => null]);
            
            return redirect()->route('categories.index')
                ->with('success', "Kategori '{$category->name}' berhasil dihapus. {$itemCount} barang dipindahkan ke tanpa kategori.");
        }
        
        $category->delete();
        
        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}


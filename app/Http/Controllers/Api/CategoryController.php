<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // READ Index: Ambil semua kategori
    public function index()
    {
        $categories = Category::all(); 
        return response()->json($categories);
    }

    // CREATE Store: Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:categories,nama|max:255',
        ]);

        $category = Category::create($request->all());
        return response()->json(['message' => 'Kategori berhasil ditambahkan!', 'data' => $category], 201);
    }

    // READ Show: Tampil satu kategori (untuk Edit)
    public function show(Category $category)
    {
        return response()->json($category);
    }

    // UPDATE: Update data kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama' => 'required|unique:categories,nama,' . $category->id . '|max:255',
        ]);

        $category->update($request->all());
        return response()->json(['message' => 'Kategori berhasil diperbarui!', 'data' => $category]);
    }

    // DELETE: Hapus kategori
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus!']);
    }
}
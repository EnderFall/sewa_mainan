<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('toys')->latest()->paginate(20);
        $archivedCategories = Category::onlyTrashed()->withCount('toys')->latest('deleted_at')->paginate(20);
        return view('admin.categories.index', compact('categories', 'archivedCategories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories',
            'description' => 'nullable|string|max:500',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(Category $category)
    {
        $category->loadCount('toys');
        $toys = $category->toys()->paginate(12);
        return view('admin.categories.show', compact('category', 'toys'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $category)
    {
        if ($category->toys()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki mainan');
        }

        $category->delete();
        
        \App\Models\ActivityLog::log(
            'delete_category',
            "Menghapus kategori: {$category->name}",
            $category
        );
        
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus');
    }

    public function restore($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        \App\Models\ActivityLog::log(
            'restore_category',
            "Memulihkan kategori: {$category->name}",
            $category
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dipulihkan!');
    }

    public function forceDestroy($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        
        if ($category->toys()->count() > 0) {
            return back()->with('error', 'Kategori tidak bisa dihapus permanen karena masih memiliki mainan');
        }
        
        $categoryName = $category->name;
        $category->forceDelete();

        \App\Models\ActivityLog::log(
            'force_delete_category',
            "Menghapus permanen kategori: {$categoryName}"
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus permanen!');
    }
}

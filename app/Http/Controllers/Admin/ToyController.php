<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ToyController extends Controller
{
    /**
     * Display a listing of toys
     */
    public function index(Request $request)
    {
        $query = Toy::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $toys = $query->latest()->paginate(15);
        
        // Get archived (soft deleted) toys
        $archivedQuery = Toy::onlyTrashed()->with('category');
        
        if ($request->filled('search')) {
            $archivedQuery->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $archivedQuery->where('category_id', $request->category_id);
        }
        
        $archivedToys = $archivedQuery->latest('deleted_at')->paginate(15);
        
        $categories = Category::all();

        return view('admin.toys.index', compact('toys', 'archivedToys', 'categories'));
    }

    /**
     * Show the form for creating a new toy
     */
    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.toys.create', compact('categories'));
    }

    /**
     * Store a newly created toy
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:toys,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'age_min' => 'required|integer|min:0',
            'age_max' => 'required|integer|min:0|gte:age_min',
            'base_rental_price' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:0',
            'default_condition' => 'required|in:good,fair,poor',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('toys', 'public');
        }

        $validated['stock_available'] = $validated['stock_total'];
        $validated['is_active'] = $request->has('is_active');

        $toy = Toy::create($validated);

        // Log activity
        \App\Models\ActivityLog::log(
            'create_toy',
            "Membuat mainan baru: {$toy->name}",
            $toy
        );

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil ditambahkan!');
    }

    /**
     * Display the specified toy
     */
    public function show(Toy $toy)
    {
        $toy->load('category', 'images', 'orderItems.order');
        return view('admin.toys.show', compact('toy'));
    }

    /**
     * Show the form for editing the specified toy
     */
    public function edit(Toy $toy)
    {
        $categories = Category::active()->get();
        return view('admin.toys.edit', compact('toy', 'categories'));
    }

    /**
     * Update the specified toy
     */
    public function update(Request $request, Toy $toy)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:toys,code,' . $toy->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'age_min' => 'required|integer|min:0',
            'age_max' => 'required|integer|min:0|gte:age_min',
            'base_rental_price' => 'required|numeric|min:0',
            'stock_total' => 'required|integer|min:0',
            'default_condition' => 'required|in:good,fair,poor',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($toy->image_path) {
                Storage::disk('public')->delete($toy->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('toys', 'public');
        }

        // Update stock_available proportionally if stock_total changed
        if ($validated['stock_total'] != $toy->stock_total) {
            $difference = $validated['stock_total'] - $toy->stock_total;
            $validated['stock_available'] = max(0, $toy->stock_available + $difference);
        }

        $validated['is_active'] = $request->has('is_active');

        $toy->update($validated);

        // Log activity
        \App\Models\ActivityLog::log(
            'update_toy',
            "Mengupdate mainan: {$toy->name}",
            $toy
        );

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil diupdate!');
    }

    /**
     * Remove the specified toy (soft delete)
     */
    public function destroy(Toy $toy)
    {
        $toyName = $toy->name;
        $toy->delete();

        // Log activity
        \App\Models\ActivityLog::log(
            'delete_toy',
            "Menghapus mainan: {$toyName}",
            $toy
        );

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil dihapus!');
    }

    /**
     * Restore the specified toy from soft delete
     */
    public function restore($id)
    {
        $toy = Toy::onlyTrashed()->findOrFail($id);
        $toy->restore();

        // Log activity
        \App\Models\ActivityLog::log(
            'restore_toy',
            "Memulihkan mainan: {$toy->name}",
            $toy
        );

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil dipulihkan!');
    }

    /**
     * Permanently delete the specified toy
     */
    public function forceDestroy($id)
    {
        $toy = Toy::onlyTrashed()->findOrFail($id);
        $toyName = $toy->name;
        
        // Delete image if exists
        if ($toy->image_path) {
            Storage::disk('public')->delete($toy->image_path);
        }
        
        $toy->forceDelete();

        // Log activity
        \App\Models\ActivityLog::log(
            'force_delete_toy',
            "Menghapus permanen mainan: {$toyName}"
        );

        return redirect()->route('admin.toys.index')
            ->with('success', 'Mainan berhasil dihapus permanen!');
    }
}

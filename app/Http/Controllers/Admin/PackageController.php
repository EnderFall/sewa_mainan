<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalPackage;
use App\Models\Toy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = RentalPackage::withCount('packageItems')->latest()->paginate(20);
        $archivedPackages = RentalPackage::onlyTrashed()->withCount('packageItems')->latest('deleted_at')->paginate(20);
        return view('admin.packages.index', compact('packages', 'archivedPackages'));
    }

    public function create()
    {
        $toys = Toy::where('is_active', true)
            ->where('stock_available', '>', 0)
            ->get();
        return view('admin.packages.create', compact('toys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:200|unique:rental_packages',
            'description' => 'nullable|string',
            'price_daily' => 'required|numeric|min:0',
            'price_weekly' => 'nullable|numeric|min:0',
            'price_monthly' => 'nullable|numeric|min:0',
            'min_age' => 'nullable|integer|min:0',
            'max_age' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'toys' => 'required|array|min:2',
            'toys.*.id' => 'required|exists:toys,id',
            'toys.*.quantity' => 'required|integer|min:1',
        ]);

        $package = RentalPackage::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_daily' => $request->price_daily,
            'price_weekly' => $request->price_weekly,
            'price_monthly' => $request->price_monthly,
            'min_age' => $request->min_age,
            'max_age' => $request->max_age,
            'is_active' => $request->is_active ?? true,
        ]);

        foreach ($request->toys as $toy) {
            $package->items()->create([
                'toy_id' => $toy['id'],
                'quantity' => $toy['quantity'],
            ]);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil ditambahkan');
    }

    public function show(RentalPackage $package)
    {
        $package->load('items.toy');
        return view('admin.packages.show', compact('package'));
    }

    public function edit(RentalPackage $package)
    {
        $package->load('items.toy');
        $toys = Toy::where('is_active', true)->get();
        return view('admin.packages.edit', compact('package', 'toys'));
    }

    public function update(Request $request, RentalPackage $package)
    {
        $request->validate([
            'name' => 'required|string|max:200|unique:rental_packages,name,' . $package->id,
            'description' => 'nullable|string',
            'price_daily' => 'required|numeric|min:0',
            'price_weekly' => 'nullable|numeric|min:0',
            'price_monthly' => 'nullable|numeric|min:0',
            'min_age' => 'nullable|integer|min:0',
            'max_age' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'toys' => 'required|array|min:2',
            'toys.*.id' => 'required|exists:toys,id',
            'toys.*.quantity' => 'required|integer|min:1',
        ]);

        $package->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_daily' => $request->price_daily,
            'price_weekly' => $request->price_weekly,
            'price_monthly' => $request->price_monthly,
            'min_age' => $request->min_age,
            'max_age' => $request->max_age,
            'is_active' => $request->is_active ?? true,
        ]);

        // Delete old items and create new ones
        $package->items()->delete();
        foreach ($request->toys as $toy) {
            $package->items()->create([
                'toy_id' => $toy['id'],
                'quantity' => $toy['quantity'],
            ]);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil diupdate');
    }

    public function destroy(RentalPackage $package)
    {
        $packageName = $package->name;
        $package->delete();
        
        \App\Models\ActivityLog::log('delete_package', "Menghapus paket: {$packageName}", $package);
        
        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil dihapus');
    }

    public function restore($id)
    {
        $package = RentalPackage::onlyTrashed()->findOrFail($id);
        $package->restore();

        \App\Models\ActivityLog::log('restore_package', "Memulihkan paket: {$package->name}", $package);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil dipulihkan!');
    }

    public function forceDestroy($id)
    {
        $package = RentalPackage::onlyTrashed()->findOrFail($id);
        $packageName = $package->name;
        $package->forceDelete();

        \App\Models\ActivityLog::log('force_delete_package', "Menghapus permanen paket: {$packageName}");

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil dihapus permanen!');
    }
}

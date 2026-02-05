<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use App\Models\RentalPackage;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display catalog/homepage with toys
     */
    public function index(Request $request)
    {
        $query = Toy::with('category')->active();

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by age
        if ($request->filled('age')) {
            $age = (int) $request->age;
            $query->where('age_min', '<=', $age)
                  ->where('age_max', '>=', $age);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('base_rental_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('base_rental_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
        }

        $toys = $query->paginate(12);
        $categories = Category::active()->get();
        $packages = RentalPackage::active()->take(3)->get();

        return view('customer.catalog.index', compact('toys', 'categories', 'packages'));
    }

    /**
     * Display toy detail
     */
    public function show(Toy $toy)
    {
        $toy->load('category', 'images');
        
        // Related toys in same category
        $relatedToys = Toy::where('category_id', $toy->category_id)
            ->where('id', '!=', $toy->id)
            ->active()
            ->available()
            ->take(4)
            ->get();

        return view('customer.catalog.show', compact('toy', 'relatedToys'));
    }
}

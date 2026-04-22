<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\products;
use App\Models\Category;
use App\Models\Brand;

class productsController extends Controller
{
    // ==========================
    // 🛍️ DEALS PAGE
    // ==========================
    public function deals(Request $request, $category = null)
    {
        
        $query = products::query();

        // ==========================
        // 🗂️ CATEGORY MAP
        // ==========================
        $categoryMap = [
            'lawn-garden'   => 'Lawn & Garden',
            'automotive'    => 'Automotive',
            'camera-photo'  => 'Camera & Photo',
            'books'         => 'Books',
            'jewelry'       => 'Jewelry',
            'baby'          => 'Baby',
            'office'        => 'Office Supplies',
        ];

        $displayName = 'All Products';

        // ==========================
        // 🏷️ CATEGORY FILTER
        // ==========================
        if ($category && isset($categoryMap[$category])) {
            $categoryName = $categoryMap[$category];

            $query->whereHas('category', function ($q) use ($categoryName) {
                $q->where('name', $categoryName);
            });

            $displayName = $categoryName;
        }

        // ==========================
        // 🔍 SEARCH
        // ==========================
        

        // ==========================
        // 🏢 BRAND
        // ==========================
        if ($request->filled('brand')) {
    $query->where('brands_id', $request->input('brand'));
                  }

        // ==========================
        // ⭐ TYPES
        // ==========================
        $type = $request->input('types');
        

        $typeMap = [
            'Accessories' => 3,
            'Bags And Cases' => 4,
            'Binoculars' => 5,
            'Digital Cameras' => 6,
        ];

        if ($type === 'popular') {
            $query->orderBy('finasell', 'desc');

        }  
            

        elseif ($type === 'rated') {
    $query->withAvg('ratings', 'rating')
          ->orderByDesc('ratings_avg_rating');
}
        
        elseif (isset($typeMap[$type])) {
            $query->where('type_id', $typeMap[$type]);
        }

        // ==========================
        // 📦 DATA LOAD
        // ==========================
        $products = $query->latest()->paginate(12);

        
        $brands = Brand::all();
        $types = array_keys($typeMap);
        $categoryInput = $category;

        // ==========================
        // 👤 AUTH VIEW SWITCH
        // ==========================
        if (Auth::check()) {
            return view('deals.auth', compact(
                'products',
                'category',
                'brands',
                'types',
                'categoryInput',
                'displayName'
            ));
        }

        return view('deals.guest', compact(
            'products',
            'category',
            'brands',
            'types',
            'categoryInput',
            'displayName'
        ));
    }

    // ==========================
    // ➕ CREATE PRODUCT
    // ==========================
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('products.create', compact('categories', 'brands'));
    }

    // ==========================
    // 👁️ SHOW PRODUCT
    // ==========================
    public function show($id)
    {
        $product = products::with(['category', 'brand', 'type', 'ratings'])
            ->findOrFail($id);

        return view('products.show', compact('product'));
    }

    // ==========================
    // 💾 STORE PRODUCT
    // ==========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'brand_id' => 'required',
            'price' => 'required|numeric',
        ]);

        products::create($validated);

        return redirect()->route('products.index');
    }
}


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ProductPageController extends Controller
{
    public function __invoke(Request $request)
    {
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();

        $query = Product::latest();

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->with('subcategories')->first();
            if ($category) {
                $categoryIds = [$category->id];
                if ($category->subcategories->count() > 0) {
                    $categoryIds = array_merge($categoryIds, $category->subcategories->pluck('id')->toArray());
                }
                $query->whereIn('category_id', $categoryIds);
            }
        }

        $products = $query->paginate(12)->appends(request()->query());

        return view('pages.products', compact('categories', 'products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        // Fetch related products (same category)
        $relatedProducts = Product::where('category_id', $product->category_id)
                                    ->where('id', '!=', $product->id)
                                    ->take(4)
                                    ->get();

        return view('pages.product-detail', compact('product', 'relatedProducts'));
    }
}

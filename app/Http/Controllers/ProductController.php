<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->category;
        
        $products = Product::when($selectedCategory, function ($query) use ($selectedCategory) {
            return $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        })->paginate(12);

        return view('products.index', compact('products', 'categories', 'selectedCategory'));
    }
}
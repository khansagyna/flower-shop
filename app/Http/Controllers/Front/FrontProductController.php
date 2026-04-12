<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class FrontProductController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::all(),
            'products'   => Product::latest()->take(6)->get()
        ]);
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->get();

        return view('category', compact('category', 'products'));
    }
}

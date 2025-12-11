<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller; // ← ini WAJIB, dan sudah benar
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::latest()->take(6)->get();

        return view('home', compact('categories', 'products'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->get();

        return view('category', compact('category', 'products'));
    }
}

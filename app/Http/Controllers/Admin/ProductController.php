<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * LIST PRODUK ADMIN
     */
    public function index()
    {
        $products   = Product::with('category')->latest()->get();
        $categories = Category::all(); // WAJIB untuk modal create/edit

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * FORM TAMBAH PRODUK (KALAU PAKAI HALAMAN TERPISAH)
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * SIMPAN PRODUK BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image',
            'description' => 'nullable|string',
        ]);

        // Simpan gambar
        $imageName = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('product-images'), $imageName);

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image'       => $imageName,
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * FORM EDIT PRODUK
     */
    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * UPDATE PRODUK
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('image')) {

            // Hapus file lama
            $oldPath = public_path('product-images/'.$product->image);
            if (file_exists($oldPath)) unlink($oldPath);

            // Upload baru
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('product-images'), $imageName);

            $product->image = $imageName;
        }

        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image'       => $product->image,
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * HAPUS PRODUK
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar dari folder
        $filePath = public_path('product-images/' . $product->image);
        if (file_exists($filePath)) unlink($filePath);

        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}

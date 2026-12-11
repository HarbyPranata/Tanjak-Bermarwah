<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(): View
    {
        $products = Product::latest()->paginate(10);

        return view('admin.product-management', [
            'mode' => 'index',
            'products' => $products,
            'product' => null,
        ]);
    }


    // Form tambah produk
    public function create(): View
    {
        return view('admin.product-management', [
            'mode' => 'create',
            'product' => null,
        ]);
    }


    // Menyimpan produk baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'category' => 'nullable|string|max:255',

            'description' => 'nullable|string',

            'price' => 'required|numeric|min:0',

            'stock' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);


        // Upload gambar
        if ($request->hasFile('image')) {

            $validated['image'] = $request->file('image')
                ->store('products', 'public');

        }


        $validated['is_active'] = $request->boolean('is_active');

        Product::create($validated);


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }


    // Form edit produk
    public function edit(Product $product): View
    {
        return view('admin.product-management', [
            'mode' => 'edit',
            'product' => $product,
        ]);
    }


    // Memperbarui produk
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {

        $validated = $request->validate([

            'name' => 'required|string|max:255',

            'category' => 'nullable|string|max:255',

            'description' => 'nullable|string',

            'price' => 'required|numeric|min:0',

            'stock' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        ]);


        // Mengganti gambar lama
        if ($request->hasFile('image')) {

            if ($product->image) {

                Storage::disk('public')->delete($product->image);

            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');

        }


        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }


    // Menghapus produk
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image) {

            Storage::disk('public')->delete($product->image);

        }

        $product->delete();


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}

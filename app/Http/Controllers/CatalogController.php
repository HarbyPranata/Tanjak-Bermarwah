<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $products = Product::where('is_active', true)
            ->latest()
            ->get();

        return view('katalog', compact('products'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [

            'totalProducts' => Product::count(),

            'activeProducts' => Product::where('is_active', true)
                ->count(),

            'totalOrders' => Order::count(),

            'pendingOrders' => Order::where('status', 'pending')
                ->count(),

        ]);
    }
}

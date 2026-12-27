<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();

        $totalStock = Product::sum('stock_quantity');

        $lowStockProducts = Product::where('stock_quantity', '<=', 5)
            ->where('is_active', true)
            ->count();

        $recentProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalCustomers',
            'totalStock',
            'lowStockProducts',
            'recentProducts'
        ));
    }
}

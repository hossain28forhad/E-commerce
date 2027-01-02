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
        $threshold = (int) config('inventory.low_stock_threshold', 5);

        // Store statistics
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalCustomers = User::where('role', User::ROLE_CUSTOMER)->count();

        $totalStock = Product::sum('stock_quantity');

        // Inventory statistics (active products only)
        $lowStockProducts = Product::where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<=', $threshold)
            ->count();

        $outOfStockProducts = Product::where('is_active', true)
            ->where('stock_quantity', '<=', 0)
            ->count();

        // Low stock product list
        $lowStockList = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<=', $threshold)
            ->orderBy('stock_quantity')
            ->take(10)
            ->get();

        // Out of stock product list
        $outOfStockList = Product::with(['category', 'brand'])
            ->where('is_active', true)
            ->where('stock_quantity', '<=', 0)
            ->latest()
            ->take(10)
            ->get();

        // Recent products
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
            'outOfStockProducts',
            'lowStockList',
            'outOfStockList',
            'recentProducts',
            'threshold'
        ));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = Order::query()
            ->where('status', '!=', 'cancelled')
            ->sum('total');

        $pendingOrdersCount = Order::query()
            ->where('status', 'pending')
            ->count();

        $poOrdersCount = Order::query()
            ->where('status', 'preorder')
            ->count();

        $activeProductsCount = Product::query()
            ->where('is_active', true)
            ->count();

        $poProductsCount = Product::query()
            ->where('is_active', true)
            ->where('is_preorder', true)
            ->count();

        $lowStockProducts = Product::query()
            ->where('stock', '<=', 10)
            ->where('is_preorder', false)
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $recentOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'totalRevenue'       => $totalRevenue,
            'pendingOrdersCount' => $pendingOrdersCount,
            'poOrdersCount'      => $poOrdersCount,
            'activeProductsCount'=> $activeProductsCount,
            'poProductsCount'    => $poProductsCount,
            'lowStockProducts'   => $lowStockProducts,
            'recentOrders'       => $recentOrders,
        ]);
    }
}

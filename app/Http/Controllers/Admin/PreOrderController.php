<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class PreOrderController extends Controller
{
    public function index(): View
    {
        $poProducts = Product::query()
            ->with('category')
            ->where('is_preorder', true)
            ->latest()
            ->get();

        $poOrders = Order::query()
            ->withCount('items')
            ->where(function ($q) {
                $q->where('is_preorder', true)
                    ->orWhere('status', 'preorder');
            })
            ->latest()
            ->paginate(15);

        return view('admin.preorder.index', [
            'poProducts' => $poProducts,
            'poOrders' => $poOrders,
        ]);
    }
}

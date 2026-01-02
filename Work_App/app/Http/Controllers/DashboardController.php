<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();

    // 🔍 البحث بالاسم
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // 🔽 الفلترة
    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'best':
                // 🔥 نحسب أكثر المنتجات مبيعاً بناءً على order_items
               $query = Product::leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
    ->selectRaw('products.id, products.name, products.price, products.image, COUNT(order_items.id) as sales_count')
    ->whereNull('products.deleted_at')
    ->groupBy('products.id', 'products.name', 'products.price', 'products.image')
    ->orderByDesc('sales_count');
                break;

            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
        }
    }

    $products = $query->get();

    return view('dashboard.index', compact('products'));
}
}

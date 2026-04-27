<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_revenue'      => Order::whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_SHIPPED])->sum(\DB::raw('total_amount + shipping_cost')),
            'total_orders'       => Order::count(),
            'pending_orders'     => Order::where('status', Order::STATUS_PENDING)->count(),
            'processing_orders'  => Order::where('status', Order::STATUS_PROCESSING)->count(),
            'pending_payments'   => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'total_customers'    => User::where('role', '!=', 'admin')->count(),
            'total_products'     => Product::count(),
            'low_stock_products' => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
        ];

        $recentOrders = Order::with(['user', 'payment', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        $topProducts = Product::with('category')
            ->withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        $recentPayments = Payment::with(['order.user'])
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'categories',
            'recentOrders',
            'recentPayments',
            'stats',
            'topProducts',
        ));
    }
}

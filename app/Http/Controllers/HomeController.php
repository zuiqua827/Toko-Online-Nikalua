<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    public function index(Request $request): View
    {
        $selectedCategory = $request->integer('category_id') ?: null;

        $featured = $this->productService->getFeaturedProducts(12);

        $categories = Category::withCount([
            'products' => fn($query) => $query->available(),
        ])->get();

        $products = $selectedCategory
            ? $featured->where('category_id', $selectedCategory)->values()
            : $featured;

        $products = $products->take(6);

        $heroStats = [
            'available_products' => Product::available()->count(),
            'completed_orders'   => Order::where('status', Order::STATUS_DELIVERED)->count(),
            'customers'          => User::where('role', '!=', 'admin')->count(),
        ];

        $testimonials = Review::approved()
            ->with(['user', 'product'])
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact(
            'categories',
            'heroStats',
            'products',
            'selectedCategory',
            'testimonials',
        ));
    }
}

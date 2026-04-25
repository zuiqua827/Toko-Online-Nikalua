<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ProductService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    public function index(): View
    {
        $featured    = $this->productService->getFeaturedProducts(8);
        $bestSellers = $this->productService->getBestSellers(4);
        $newMenus    = $this->productService->getNewMenu(4);
        $categories  = Category::withCount(['products' => fn($q) => $q->available()])->get();
        $products    = $featured;

        return view('home', compact('featured', 'bestSellers', 'newMenus', 'categories', 'products'));
    }
}
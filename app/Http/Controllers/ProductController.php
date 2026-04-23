<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        return view('pages.home.index');
    }

    public function index(): View
    {
        return view('pages.product.index');
    }

    public function show(Product $product): View
    {
        return view('pages.product.show', compact('product'));
    }
}

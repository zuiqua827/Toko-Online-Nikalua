<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('pages.product.index');
    }

    public function show(Category $category): View
    {
        return view('pages.product.index', compact('category'));
    }
}

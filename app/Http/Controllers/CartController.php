<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    public function index(): View
    {
        return view('pages.cart.index');
    }

    public function store(): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    public function update(): RedirectResponse
    {
        return redirect()->route('cart.index');
    }

    public function destroy(): RedirectResponse
    {
        return redirect()->route('cart.index');
    }
}

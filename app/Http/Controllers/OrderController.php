<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function checkout(): View
    {
        return view('pages.checkout.index');
    }

    public function store(): RedirectResponse
    {
        return redirect()->route('checkout.success');
    }

    public function success(): View
    {
        return view('pages.checkout.success');
    }

    public function show(Order $order): View
    {
        return view('pages.checkout.success', compact('order'));
    }

    public function apiShow(Order $order): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status?->value,
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'total_orders'    => $user->orders()->count(),
            'pending_orders'  => $user->orders()->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])->count(),
            'completed_orders'=> $user->orders()->where('status', Order::STATUS_DELIVERED)->count(),
            'cancelled_orders'=> $user->orders()->where('status', Order::STATUS_CANCELLED)->count(),
        ];

        $recentOrders = $user->orders()
            ->with(['items.product', 'payment', 'shipment'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.user', compact('stats', 'recentOrders'));
    }
}


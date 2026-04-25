<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    /**
     * Display shipment tracking for a specific order.
     */
    public function track(int $orderId): View
    {
        $order = Order::with('shipment')->findOrFail($orderId);

        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('orders.track', compact('order'));
    }

    /**
     * Return JSON shipment data (API-style).
     */
    public function show(Shipment $shipment): JsonResponse
    {
        return response()->json([
            'data' => [
                'id'              => $shipment->id,
                'method'          => $shipment->method,
                'method_label'    => $shipment->method_label,
                'status'          => $shipment->status,
                'status_label'    => $shipment->status_label,
                'courier'         => $shipment->courier,
                'tracking_number' => $shipment->tracking_number,
                'shipping_cost'   => $shipment->shipping_cost,
                'distance_km'     => $shipment->distance_km,
                'estimated_time'  => $shipment->estimated_time,
                'shipped_at'      => $shipment->shipped_at?->toDateTimeString(),
                'delivered_at'    => $shipment->delivered_at?->toDateTimeString(),
            ],
        ]);
    }
}


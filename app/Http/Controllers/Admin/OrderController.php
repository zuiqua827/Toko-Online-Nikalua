<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function index(Request $request): View
    {
        $status = $request->get('status');

        $orders = $status
            ? $this->orderService->getOrdersByStatus($status)
            : $this->orderService->getAllOrders();

        $statuses = Order::statuses();

        return view('admin.orders.index', compact('orders', 'statuses', 'status'));
    }

    public function show(int $id): View
    {
        $order    = $this->orderService->getOrderDetail($id);
        $statuses = Order::statuses();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(Order::statuses()))],
        ]);

        $this->orderService->updateOrderStatus($id, $request->status);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function addShipment(Request $request, int $orderId): RedirectResponse
    {
        $order = Order::with('shipment')->findOrFail($orderId);

        $rules = [
            'courier'           => ['required', 'string', 'max:100'],
            'tracking_number'   => ['required', 'string', 'max:100'],
            'estimated_arrival' => ['required', 'date', 'after:today'],
        ];

        // For internal delivery, allow distance update
        if ($order->shipment?->method === Shipment::METHOD_INTERNAL) {
            $rules['distance_km'] = ['nullable', 'numeric', 'min:0.1', 'max:50'];
        }

        $request->validate($rules);

        $updateData = [
            'courier'           => $request->courier,
            'tracking_number'   => $request->tracking_number,
            'status'            => Shipment::STATUS_ON_DELIVERY,
            'estimated_arrival' => $request->estimated_arrival,
            'shipped_at'        => now(),
        ];

        if ($request->has('distance_km') && $order->shipment?->method === Shipment::METHOD_INTERNAL) {
            $updateData['distance_km'] = $request->distance_km;
            // Recalculate cost if distance changed
            $costPerKm = 5000;
            $updateData['shipping_cost'] = max(1, $request->distance_km) * $costPerKm;
        }

        Shipment::updateOrCreate(
            ['order_id' => $orderId],
            $updateData,
        );

        $this->orderService->updateOrderStatus($orderId, Order::STATUS_SHIPPED);

        return back()->with('success', 'Informasi pengiriman berhasil ditambahkan.');
    }
}


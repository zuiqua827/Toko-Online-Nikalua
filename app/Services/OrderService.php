<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected OrderRepositoryInterface $orderRepository,
        protected ProductRepositoryInterface $productRepository,
        protected ShipmentService $shipmentService,
    ) {}

    public function createOrder(int $userId, array $data, array $cartItems): Order
    {
        return DB::transaction(function () use ($userId, $data, $cartItems) {
            $subtotal = 0;

            foreach ($cartItems as $item) {
                $product = $this->productRepository->find($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi.");
                }
                $subtotal += $product->price * $item['quantity'];
            }

            // Calculate shipping
            $shippingCost = $this->shipmentService->calculateCost(
                $data['shipment_method'],
                $data['distance_km'] ?? null
            );
            $grandTotal = $subtotal + $shippingCost;

            /** @var Order $order */
            $order = $this->orderRepository->create([
                'user_id'          => $userId,
                'status'           => Order::STATUS_PENDING,
                'total_amount'     => $subtotal,
                'shipping_cost'    => $shippingCost,
                'shipping_method'  => $data['shipment_method'],
                'notes'            => $data['notes'] ?? null,
                'shipping_name'    => $data['shipping_name'],
                'shipping_phone'   => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($cartItems as $item) {
                $product = $this->productRepository->find($item['product_id']);

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $item['quantity'],
                    'price'        => $product->price,
                    'subtotal'     => $product->price * $item['quantity'],
                ]);

                $this->productRepository->updateStock($product->id, $item['quantity']);
            }

            // Create payment record (grand total includes shipping)
            $order->payment()->create([
                'method' => $data['payment_method'],
                'status' => Payment::STATUS_UNPAID,
                'amount' => $grandTotal,
            ]);

            // Create shipment record
            $this->shipmentService->createForOrder($order, $data);

            return $order;
        });
    }

    public function getUserOrders(int $userId)
    {
        return $this->orderRepository->getByUser($userId);
    }

    public function getOrderDetail(int $orderId)
    {
        return $this->orderRepository->findWithRelations($orderId);
    }

    public function updateOrderStatus(int $id, string $status): bool
    {
        return $this->orderRepository->updateStatus($id, $status);
    }

    public function getAllOrders()
    {
        return $this->orderRepository->getAllWithRelations();
    }

    public function getOrdersByStatus(string $status)
    {
        return $this->orderRepository->getByStatus($status);
    }

    public function cancelOrder(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId) {
            $order = $this->orderRepository->findWithRelations($orderId);

            if (!in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])) {
                throw new \Exception('Pesanan tidak dapat dibatalkan.');
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    $this->productRepository->restoreStock($item->product_id, $item->quantity);
                }
            }

            $this->orderRepository->updateStatus($orderId, Order::STATUS_CANCELLED);

            if ($order->payment) {
                $order->payment->update(['status' => Payment::STATUS_FAILED]);
            }

            return $order->fresh();
        });
    }
}


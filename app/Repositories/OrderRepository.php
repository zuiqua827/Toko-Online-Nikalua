<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return Order::query()
            ->with(['items.product', 'payment', 'shipment'])
            ->where('order_number', $orderNumber)
            ->first();
    }
}

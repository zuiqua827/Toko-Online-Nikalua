<?php

namespace App\Repositories\Contracts;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function findByOrderNumber(string $orderNumber): ?Order;
}

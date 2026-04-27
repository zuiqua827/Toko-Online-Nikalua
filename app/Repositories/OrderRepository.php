<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function getByUser(int $userId, int $perPage = 10)
    {
        return $this->model->with(['items.product', 'payment'])
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function getByStatus(string $status, int $perPage = 15)
    {
        return $this->model->with(['user', 'items.product', 'payment', 'shipment'])
            ->where('status', $status)
            ->latest()
            ->paginate($perPage);
    }

    public function findWithRelations(int $id)
    {
        return $this->model->with(['user', 'items.product', 'payment', 'shipment'])
            ->findOrFail($id);
    }

    public function updateStatus(int $id, string $status): bool
    {
        return (bool) $this->model->findOrFail($id)->update(['status' => $status]);
    }

    public function getAllWithRelations(int $perPage = 15)
    {
        return $this->model->with(['user', 'items.product', 'payment', 'shipment'])
            ->latest()
            ->paginate($perPage);
    }
}

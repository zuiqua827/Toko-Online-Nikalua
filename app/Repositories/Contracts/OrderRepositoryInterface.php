<?php

namespace App\Repositories\Contracts;

interface OrderRepositoryInterface extends BaseRepositoryInterface
{
    public function getByUser(int $userId, int $perPage = 10);
    public function getByStatus(string $status, int $perPage = 15);
    public function findWithRelations(int $id);
    public function updateStatus(int $id, string $status): bool;
}
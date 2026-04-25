<?php

namespace App\Repositories\Contracts;

interface ProductRepositoryInterface extends BaseRepositoryInterface
{
    public function findBySlug(string $slug);
    public function getAvailable(int $perPage = 12);
    public function getByCategory(int $categoryId, int $perPage = 12);
    public function search(string $query, int $perPage = 12);
    public function updateStock(int $id, int $quantity): bool;
    public function restoreStock(int $id, int $quantity): bool;
    public function allWithTrashed(int $perPage = 15);

    /** Return paginated best-sellers. */
    public function getBestSellers(int $perPage = 8);

    /** Return paginated new-menu items. */
    public function getNewMenu(int $perPage = 8);
}
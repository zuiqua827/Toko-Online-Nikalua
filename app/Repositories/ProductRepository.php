<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /* ─── Required by interface ──────────────────────────── */

    public function findBySlug(string $slug): Product
    {
        return $this->model
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function getAvailable(int $perPage = 12)
    {
        return $this->model
            ->with('category')
            ->available()
            ->latest()
            ->paginate($perPage);
    }

    public function getByCategory(int $categoryId, int $perPage = 12)
    {
        return $this->model
            ->with('category')
            ->where('category_id', $categoryId)
            ->available()
            ->latest()
            ->paginate($perPage);
    }

    public function search(string $query, int $perPage = 12)
    {
        return $this->model
            ->with('category')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->available()
            ->latest()
            ->paginate($perPage);
    }

    public function updateStock(int $id, int $quantity): bool
    {
        return (bool) $this->model
            ->findOrFail($id)
            ->decrement('stock', $quantity);
    }

    public function restoreStock(int $id, int $quantity): bool
    {
        return (bool) $this->model
            ->findOrFail($id)
            ->increment('stock', $quantity);
    }

    public function allWithTrashed(int $perPage = 15)
    {
        return $this->model
            ->withTrashed()
            ->with('category')
            ->latest()
            ->paginate($perPage);
    }

    public function getBestSellers(int $perPage = 8)
    {
        return $this->model
            ->with('category')
            ->bestSeller()
            ->latest()
            ->paginate($perPage);
    }

    public function getNewMenu(int $perPage = 8)
    {
        return $this->model
            ->with('category')
            ->newMenu()
            ->latest()
            ->paginate($perPage);
    }

    /* ─── Extra helpers (not in interface) ──────────────── */

    /** Featured products for homepage (mix of best-seller + new). */
    public function getFeatured(int $limit = 8)
    {
        return $this->model
            ->with('category')
            ->available()
            ->where(fn($q) => $q->where('is_best_seller', true)->orWhere('is_new', true))
            ->latest()
            ->limit($limit)
            ->get();
    }

    /** Admin stats count. */
    public function countByCategory(): array
    {
        return $this->model
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->pluck('total', 'category.name')
            ->toArray();
    }
}
<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginateStorefront(int $perPage = 12): LengthAwarePaginator
    {
        return Product::query()
            ->with('category')
            ->latest('id')
            ->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Product
    {
        return Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->first();
    }
}

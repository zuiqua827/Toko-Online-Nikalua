<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function paginateStorefront(int $perPage = 12): LengthAwarePaginator;

    public function findBySlug(string $slug): ?Product;
}

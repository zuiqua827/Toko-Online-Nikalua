<?php

namespace App\Repositories\Interfaces;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryInterface
{
    /** Semua kategori aktif, terurut. */
    public function allActive(): Collection;

    /** Semua kategori untuk admin (termasuk non-aktif). */
    public function all(): Collection;

    /** Kategori dengan jumlah produk aktif. */
    public function allWithProductCount(): Collection;

    public function findById(int $id): ?Category;

    public function findBySlug(string $slug): ?Category;

    public function create(array $data): Category;

    public function update(Category $category, array $data): Category;

    public function delete(Category $category): bool;
}
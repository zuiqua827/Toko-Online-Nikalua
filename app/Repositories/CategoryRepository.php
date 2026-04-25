<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly Category $model) {}

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allWithProductCount(): Collection
    {
        return $this->model
            ->withActiveProductCount()
            ->ordered()
            ->get();
    }

    public function findById(int $id): ?Category
    {
        return $this->model->find($id);
    }

    public function findBySlug(string $slug): ?Category
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh();
    }

    public function delete(Category $category): bool
    {
        if ($category->products()->exists()) {
            throw new \RuntimeException(
                "Kategori \"{$category->name}\" tidak bisa dihapus karena masih memiliki produk."
            );
        }

        return (bool) $category->delete();
    }
}
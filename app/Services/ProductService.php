<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    /* ─── Public-facing listing ──────────────────────────── */

    public function getProductList(array $filters = [])
    {
        if (! empty($filters['search'])) {
            return $this->productRepository->search($filters['search']);
        }

        if (! empty($filters['category_id'])) {
            return $this->productRepository->getByCategory((int) $filters['category_id']);
        }

        if (! empty($filters['tag'])) {
            return match ($filters['tag']) {
                'best-seller' => $this->productRepository->getBestSellers(),
                'new'         => $this->productRepository->getNewMenu(),
                default       => $this->productRepository->getAvailable(),
            };
        }

        return $this->productRepository->getAvailable();
    }

    public function getProduct(string $slug): Product
    {
        return $this->productRepository->findBySlug($slug);
    }

    public function getProductById(int $id): Product
    {
        return $this->productRepository->find($id);
    }

    /* ─── Featured (homepage) ────────────────────────────── */

    public function getFeaturedProducts(int $limit = 8)
    {
        return $this->productRepository->getFeatured($limit);
    }

    public function getBestSellers(int $perPage = 8)
    {
        return $this->productRepository->getBestSellers($perPage);
    }

    public function getNewMenu(int $perPage = 8)
    {
        return $this->productRepository->getNewMenu($perPage);
    }

    /* ─── Admin CRUD ─────────────────────────────────────── */

    public function getAllForAdmin()
    {
        return $this->productRepository->allWithTrashed();
    }

    public function createProduct(array $data): Product
    {
        $data['slug']          = $this->uniqueSlug($data['name']);
        $data['is_best_seller'] = (bool) ($data['is_best_seller'] ?? false);
        $data['is_new']        = (bool) ($data['is_new'] ?? false);
        $data['is_available']  = (bool) ($data['is_available'] ?? true);

        if (! empty($data['image'])) {
            $data['image'] = $data['image']->store('products', 'public');
        }

        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data): bool
    {
        $data['slug']          = $this->uniqueSlug($data['name'], $id);
        $data['is_best_seller'] = (bool) ($data['is_best_seller'] ?? false);
        $data['is_new']        = (bool) ($data['is_new'] ?? false);
        $data['is_available']  = (bool) ($data['is_available'] ?? true);

        if (! empty($data['image'])) {
            $product = $this->productRepository->find($id);
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $data['image']->store('products', 'public');
        } else {
            unset($data['image']);
        }

        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }

    public function restoreProduct(int $id): bool
    {
        return (bool) Product::withTrashed()->findOrFail($id)->restore();
    }

    /* ─── Private helpers ────────────────────────────────── */

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug  = Str::slug($name);
        $base  = $slug;
        $count = 1;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }
}
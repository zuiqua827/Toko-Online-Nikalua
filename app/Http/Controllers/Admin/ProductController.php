<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    /** List all products for admin (including soft-deleted). */
    public function index(Request $request): View
    {
        $search   = $request->get('search');
        $category = $request->get('category_id');
        $tag      = $request->get('tag');

        $query = Product::withTrashed()
            ->with('category')
            ->when($search,   fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($category, fn($q) => $q->where('category_id', $category))
            ->when($tag === 'best-seller', fn($q) => $q->where('is_best_seller', true))
            ->when($tag === 'new',         fn($q) => $q->where('is_new', true))
            ->when($tag === 'unavailable', fn($q) => $q->where('is_available', false))
            ->when($tag === 'low-stock',   fn($q) => $q->where('stock', '<=', 5)->where('stock', '>', 0))
            ->latest();

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        $stats = [
            'total'       => Product::count(),
            'available'   => Product::where('is_available', true)->count(),
            'best_seller' => Product::where('is_best_seller', true)->count(),
            'new_menu'    => Product::where('is_new', true)->count(),
            'low_stock'   => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock'=> Product::where('stock', 0)->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'stats'));
    }

    public function create(): View
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->productService->createProduct($request->validated());

        return redirect()
            ->route('admin.products.index')
            ->with('success', '✅ Produk berhasil ditambahkan.');
    }

    public function show(int $id): View
    {
        $product = Product::withTrashed()->with(['category', 'orderItems.order'])->findOrFail($id);

        $totalSold     = $product->orderItems()
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->sum('quantity');

        $totalRevenue  = $product->orderItems()
            ->whereHas('order', fn($q) => $q->where('status', 'delivered'))
            ->sum('subtotal');

        return view('admin.products.show', compact('product', 'totalSold', 'totalRevenue'));
    }

    public function edit(int $id): View
    {
        $product    = $this->productService->getProductById($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, int $id): RedirectResponse
    {
        $this->productService->updateProduct($id, $request->validated());

        return redirect()
            ->route('admin.products.index')
            ->with('success', '✅ Produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->productService->deleteProduct($id);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus (soft delete).');
    }

    /** Restore a soft-deleted product. */
    public function restore(int $id): RedirectResponse
    {
        $this->productService->restoreProduct($id);

        return redirect()
            ->route('admin.products.index')
            ->with('success', '✅ Produk berhasil dipulihkan.');
    }
}
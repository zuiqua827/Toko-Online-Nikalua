<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Review;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category_id', 'tag']);

        $products   = $this->productService->getProductList($filters);
        $categories = Category::withCount(['products' => fn($q) => $q->available()])->get();

        // Sidebar counts
        $bestSellerCount = \App\Models\Product::bestSeller()->count();
        $newMenuCount    = \App\Models\Product::newMenu()->count();

        return view('products.index', compact(
            'products', 'categories', 'filters',
            'bestSellerCount', 'newMenuCount'
        ));
    }

    public function show(string $slug): View
    {
        $product = $this->productService->getProduct($slug);

        // Related products (same category, exclude current)
        $related = \App\Models\Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->available()
            ->limit(4)
            ->get();

        $reviews = $product->approvedReviews()
            ->with('user')
            ->latest()
            ->paginate(6);

        $userReview = auth()->check()
            ? $product->reviews()->where('user_id', auth()->id())->first()
            : null;

        return view('products.show', compact('product', 'related', 'reviews', 'userReview'));
    }

    public function storeReview(Request $request, string $slug): RedirectResponse
    {
        $product = $this->productService->getProduct($slug);

        $validated = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        // Prevent duplicate reviews
        $existing = $product->reviews()->where('user_id', auth()->id())->exists();
        if ($existing) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        Review::create([
            'product_id'  => $product->id,
            'user_id'     => auth()->id(),
            'rating'      => $validated['rating'],
            'comment'     => $validated['comment'],
            'is_approved' => true, // Auto-approve for now; can be changed to false for moderation
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
    }
}

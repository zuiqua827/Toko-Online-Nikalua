<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_available',
        'is_best_seller',
        'is_new',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'is_available'   => 'boolean',
            'is_best_seller' => 'boolean',
            'is_new'         => 'boolean',
        ];
    }

    /* ─── Relations ──────────────────────────────────────── */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->reviews()->approved();
    }

    /* ─── Scopes ─────────────────────────────────────────── */

    /** Only products that can be bought right now. */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true)->where('stock', '>', 0);
    }

    /** Products marked as best-sellers. */
    public function scopeBestSeller(Builder $query): Builder
    {
        return $query->where('is_best_seller', true)->available();
    }

    /** Products marked as new additions. */
    public function scopeNewMenu(Builder $query): Builder
    {
        return $query->where('is_new', true)->available();
    }

    /* ─── Accessors ──────────────────────────────────────── */

    /** Formatted Indonesian Rupiah price. */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }

    /** Public URL of the product image (or null). */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    /** Whether the stock level is considered "low" (≤ 5). */
    public function getLowStockAttribute(): bool
    {
        return $this->stock > 0 && $this->stock <= 5;
    }

    /** Human-readable availability label. */
    public function getAvailabilityLabelAttribute(): string
    {
        if (! $this->is_available || $this->stock === 0) {
            return 'Tidak Tersedia';
        }

        if ($this->low_stock) {
            return 'Stok Terbatas';
        }

        return 'Tersedia';
    }

    /* ─── Helpers ────────────────────────────────────────── */

    /** Visible badge tags (Best Seller / New). */
    public function badges(): array
    {
        $badges = [];

        if ($this->is_best_seller) {
            $badges[] = ['type' => 'best-seller', 'label' => 'Best Seller'];
        }

        if ($this->is_new) {
            $badges[] = ['type' => 'new', 'label' => 'New'];
        }

        return $badges;
    }

    /** Total units sold via delivered orders. */
    public function totalSold(): int
    {
        return $this->orderItems()
            ->whereHas('order', fn($q) => $q->where('status', Order::STATUS_DELIVERED))
            ->sum('quantity');
    }

    /** Average rating from approved reviews. */
    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->approvedReviews()->avg('rating');
        return $avg ? round((float) $avg, 1) : null;
    }

    /** Count of approved reviews. */
    public function getReviewCountAttribute(): int
    {
        return $this->approvedReviews()->count();
    }
}

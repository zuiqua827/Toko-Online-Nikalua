<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order',
        'max_uses',
        'uses_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value'      => 'decimal:2',
            'min_order'  => 'decimal:2',
            'max_uses'   => 'integer',
            'uses_count' => 'integer',
            'is_active'  => 'boolean',
            'starts_at'  => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function isValid(?float $orderTotal = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return false;
        }

        if ($this->max_uses !== null && $this->uses_count >= $this->max_uses) {
            return false;
        }

        if ($orderTotal !== null && $orderTotal < $this->min_order) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $total): float
    {
        if ($this->type === 'percent') {
            return round($total * ($this->value / 100), 2);
        }

        return min($this->value, $total);
    }

    public function incrementUsage(): void
    {
        $this->increment('uses_count');
    }
}


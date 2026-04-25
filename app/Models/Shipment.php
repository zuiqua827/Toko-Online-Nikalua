<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'method',
        'courier',
        'tracking_number',
        'shipping_cost',
        'distance_km',
        'estimated_time',
        'delivery_lat',
        'delivery_lng',
        'status',
        'estimated_arrival',
        'shipped_at',
        'delivered_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost'     => 'decimal:2',
            'distance_km'       => 'decimal:2',
            'estimated_arrival' => 'date',
            'shipped_at'        => 'datetime',
            'delivered_at'      => 'datetime',
        ];
    }

    public const STATUS_PREPARING    = 'preparing';
    public const STATUS_ON_DELIVERY  = 'on_delivery';
    public const STATUS_DELIVERED    = 'delivered';

    public const METHOD_INTERNAL    = 'internal';
    public const METHOD_GOFOOD      = 'gofood';
    public const METHOD_SHOPEEFOOD  = 'shopeefood';

    public static function statuses(): array
    {
        return [
            self::STATUS_PREPARING   => 'Menyiapkan',
            self::STATUS_ON_DELIVERY => 'Dalam Pengiriman',
            self::STATUS_DELIVERED   => 'Terkirim',
        ];
    }

    public static function methods(): array
    {
        return [
            self::METHOD_INTERNAL   => 'Delivery Internal',
            self::METHOD_GOFOOD     => 'GoFood',
            self::METHOD_SHOPEEFOOD => 'ShopeeFood',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statuses()[$this->status] ?? $this->status;
    }

    public function getMethodLabelAttribute(): string
    {
        return self::methods()[$this->method] ?? $this->method;
    }

    public function isExternal(): bool
    {
        return in_array($this->method, [self::METHOD_GOFOOD, self::METHOD_SHOPEEFOOD]);
    }
}


<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Shipment;

class ShipmentService
{
    /**
     * Base cost per km for internal delivery.
     */
    protected float $costPerKm = 5000.0;

    /**
     * Flat rate for external food delivery platforms.
     */
    protected float $externalFlatRate = 15000.0;

    /**
     * Calculate shipping cost based on method and distance.
     */
    public function calculateCost(string $method, ?float $distanceKm = null): float
    {
        return match ($method) {
            Shipment::METHOD_INTERNAL   => $this->costPerKm * max(1, $distanceKm ?? 1),
            Shipment::METHOD_GOFOOD,
            Shipment::METHOD_SHOPEEFOOD => $this->externalFlatRate,
            default                     => 0,
        };
    }

    /**
     * Estimate delivery time string.
     */
    public function estimateTime(string $method, ?float $distanceKm = null): string
    {
        return match ($method) {
            Shipment::METHOD_INTERNAL => match (true) {
                ($distanceKm ?? 0) <= 3  => '20–30 menit',
                ($distanceKm ?? 0) <= 5  => '30–45 menit',
                ($distanceKm ?? 0) <= 10 => '45–60 menit',
                default                   => '60–90 menit',
            },
            Shipment::METHOD_GOFOOD     => '25–40 menit',
            Shipment::METHOD_SHOPEEFOOD => '30–50 menit',
            default                     => '30–60 menit',
        };
    }

    /**
     * Create shipment record for an order.
     */
    public function createForOrder(Order $order, array $data): Shipment
    {
        $method      = $data['shipment_method'];
        $distance    = $data['distance_km'] ?? null;
        $shippingCost = $this->calculateCost($method, $distance);
        $estimatedTime = $this->estimateTime($method, $distance);

        return $order->shipment()->create([
            'method'          => $method,
            'courier'         => $this->defaultCourier($method),
            'tracking_number' => $this->generateTracking($method, $order),
            'shipping_cost'   => $shippingCost,
            'distance_km'     => $distance,
            'estimated_time'  => $estimatedTime,
            'delivery_lat'    => $data['delivery_lat'] ?? null,
            'delivery_lng'    => $data['delivery_lng'] ?? null,
            'status'          => Shipment::STATUS_PREPARING,
        ]);
    }

    /**
     * Default courier name per method.
     */
    protected function defaultCourier(string $method): string
    {
        return match ($method) {
            Shipment::METHOD_INTERNAL   => 'Nikalua Internal Delivery',
            Shipment::METHOD_GOFOOD     => 'GoFood Driver',
            Shipment::METHOD_SHOPEEFOOD => 'ShopeeFood Driver',
            default                     => 'Kurir',
        };
    }

    /**
     * Generate a tracking identifier.
     */
    protected function generateTracking(string $method, Order $order): string
    {
        $prefix = match ($method) {
            Shipment::METHOD_INTERNAL   => 'NKL-INT',
            Shipment::METHOD_GOFOOD     => 'NKL-GF',
            Shipment::METHOD_SHOPEEFOOD => 'NKL-SF',
            default                     => 'NKL',
        };

        return $prefix . '-' . strtoupper(substr(uniqid(), -6));
    }

    /**
     * Get external food delivery redirect URL (simulation).
     */
    public function getExternalUrl(string $method, Order $order): ?string
    {
        return match ($method) {
            Shipment::METHOD_GOFOOD     => 'https://gofood.co.id/redirect?ref=' . $order->order_number,
            Shipment::METHOD_SHOPEEFOOD => 'https://shopeefood.co.id/redirect?ref=' . $order->order_number,
            default                     => null,
        };
    }
}


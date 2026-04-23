<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\JsonResponse;

class ShipmentController extends Controller
{
    public function show(Shipment $shipment): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $shipment->id,
                'status' => $shipment->status?->value,
                'tracking_number' => $shipment->tracking_number,
            ],
        ]);
    }
}

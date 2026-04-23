<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function show(Payment $payment): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $payment->id,
                'status' => $payment->status?->value,
            ],
        ]);
    }

    public function callback(): JsonResponse
    {
        return response()->json([
            'message' => 'Payment callback placeholder.',
        ], 202);
    }
}

<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    public function uploadProof(int $orderId, $file): Payment
    {
        $order = Order::with('payment')->findOrFail($orderId);

        $path = $file->store('payments', 'public');

        $order->payment()->updateOrCreate(
            ['order_id' => $orderId],
            [
                'proof_image' => $path,
                'status'      => Payment::STATUS_PENDING,
            ]
        );

        return $order->fresh('payment')->payment;
    }

    public function verifyPayment(int $paymentId): bool
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->update([
            'status'  => Payment::STATUS_VERIFIED,
            'paid_at' => now(),
        ]);

        // Auto-confirm order
        $payment->order()->update(['status' => Order::STATUS_CONFIRMED]);

        return true;
    }

    public function rejectPayment(int $paymentId, string $notes = ''): bool
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->update([
            'status' => Payment::STATUS_FAILED,
            'notes'  => $notes,
        ]);

        return true;
    }
}
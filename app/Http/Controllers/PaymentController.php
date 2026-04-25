<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\MidtransService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected MidtransService $midtransService,
    ) {}

    /**
     * Show payment detail for user.
     */
    public function show(Payment $payment): View
    {
        if ($payment->order->user_id !== auth()->id()) {
            abort(403);
        }

        $payment->load(['order.items.product']);

        return view('payments.show', compact('payment'));
    }

    /**
     * Get Midtrans Snap token for order payment.
     */
    public function snapToken(Request $request, int $orderId)
    {
        $request->validate([
            'payment_method' => ['required', 'string'],
        ]);

        try {
            $token = $this->midtransService->getSnapToken($orderId, $request->payment_method);

            return response()->json([
                'success' => true,
                'token'   => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Midtrans notification webhook.
     */
    public function midtransNotification(Request $request): RedirectResponse
    {
        try {
            $this->midtransService->handleNotification($request->all());
            return response('OK', 200);
        } catch (\Exception $e) {
            \Log::error('Midtrans notification error: ' . $e->getMessage());
            return response('Error', 500);
        }
    }

    /**
     * Midtrans finish redirect.
     */
    public function midtransFinish(Request $request): RedirectResponse
    {
        $orderId = $request->get('order_id');

        return redirect()
            ->route('orders.show', $orderId)
            ->with('success', 'Pembayaran sedang diproses. Status akan diperbarui otomatis.');
    }

    /**
     * Midtrans error/unfinish redirect.
     */
    public function midtransError(Request $request): RedirectResponse
    {
        $orderId = $request->get('order_id');

        return redirect()
            ->route('orders.show', $orderId)
            ->with('error', 'Pembayaran belum selesai. Silakan coba lagi.');
    }
}


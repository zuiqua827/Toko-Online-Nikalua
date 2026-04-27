<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected bool $isProduction;
    protected string $serverKey;
    protected string $clientKey;
    protected string $baseUrl;

    public function __construct(
        protected PaymentService $paymentService
    ) {
        $this->isProduction = config('payment.drivers.midtrans.is_production', false);
        $this->serverKey    = (string) (config('payment.drivers.midtrans.server_key') ?? '');
        $this->clientKey    = (string) (config('payment.drivers.midtrans.client_key') ?? '');
        $this->baseUrl      = $this->isProduction
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    /**
     * Generate Snap token for frontend payment popup.
     */
    public function getSnapToken(int $orderId, string $paymentMethod): string
    {
        if ($this->serverKey === '' || $this->clientKey === '') {
            throw new \Exception('Midtrans belum dikonfigurasi.');
        }

        $order = Order::with(['user', 'items'])->findOrFail($orderId);

        if ($order->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized.');
        }

        $itemDetails = $order->items->map(fn($item) => [
            'id'       => (string) $item->product_id,
            'price'    => (float) $item->price,
            'quantity' => (int) $item->quantity,
            'name'     => substr($item->product_name, 0, 50),
        ])->toArray();

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number . '-' . time(),
                'gross_amount' => (float) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->shipping_name,
                'phone'      => $order->shipping_phone,
            ],
            'item_details'   => $itemDetails,
            'enabled_payments' => $this->mapPaymentMethod($paymentMethod),
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->post("{$this->baseUrl}/snap/v1/transactions", $params);

        if (!$response->successful()) {
            Log::error('Midtrans Snap error', $response->json() ?? []);
            throw new \Exception('Gagal membuat transaksi Midtrans.');
        }

        return $response->json('token');
    }

    /**
     * Handle Midtrans notification webhook.
     */
    public function handleNotification(array $payload): void
    {
        if ($this->serverKey === '') {
            throw new \Exception('Midtrans belum dikonfigurasi.');
        }

        $signatureKey = $payload['signature_key'] ?? '';
        $orderId      = $payload['order_id'] ?? '';
        $statusCode   = $payload['status_code'] ?? '';
        $grossAmount  = $payload['gross_amount'] ?? '';

        // Verify signature
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        if (!hash_equals($expectedSignature, $signatureKey)) {
            throw new \Exception('Invalid signature.');
        }

        // Extract original order number (remove timestamp suffix)
        $orderNumber = explode('-', $orderId)[0] ?? $orderId;
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status'] ?? '';

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus === 'challenge') {
                $order->payment?->update(['status' => Payment::STATUS_PENDING]);
            } else {
                $this->paymentService->verifyPayment($order->payment->id);
            }
        } elseif ($transactionStatus === 'cancel' || $transactionStatus === 'deny' || $transactionStatus === 'expire') {
            $order->payment?->update([
                'status' => Payment::STATUS_FAILED,
                'notes'  => "Midtrans: {$transactionStatus}",
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->payment?->update(['status' => Payment::STATUS_PENDING]);
        }
    }

    /**
     * Map internal payment method to Midtrans enabled payments.
     */
    protected function mapPaymentMethod(string $method): array
    {
        return match ($method) {
            'bank_transfer' => ['bca_va', 'bni_va', 'bri_va', 'permata_va'],
            'e_wallet'      => ['gopay', 'shopeepay', 'dana'],
            default         => [],
        };
    }
}


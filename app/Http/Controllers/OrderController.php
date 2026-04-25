<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentService $paymentService,
        protected ShipmentService $shipmentService,
    ) {}

    /**
     * Display a listing of the user's orders.
     */
    public function index(): View
    {
        $orders = $this->orderService->getUserOrders(auth()->id());

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the checkout form.
     */
    public function create(): View
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = array_sum(array_map(
            fn($item) => $item['price'] * $item['quantity'],
            $cart
        ));

        return view('orders.create', compact('cart', 'total'));
    }

    /**
     * Store a newly created order.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $cartItems = array_map(fn($item) => [
            'product_id' => $item['product_id'],
            'quantity'   => $item['quantity'],
        ], $cart);

        try {
            $order = $this->orderService->createOrder(
                auth()->id(),
                $request->validated(),
                $cartItems
            );

            session()->forget('cart');

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified order.
     */
    public function show(int $id): View
    {
        $order = $this->orderService->getOrderDetail($id);

        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $externalUrl = $order->shipment?->isExternal()
            ? $this->shipmentService->getExternalUrl($order->shipment->method, $order)
            : null;

        return view('orders.show', compact('order', 'externalUrl'));
    }

    /**
     * Cancel the order if still pending or confirmed.
     */
    public function cancel(int $id): RedirectResponse
    {
        $order = $this->orderService->getOrderDetail($id);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        try {
            $this->orderService->cancelOrder($id);
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Upload payment proof for an order.
     */
    public function uploadPaymentProof(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'proof_image' => ['required', 'image', 'max:2048'],
        ]);

        $order = $this->orderService->getOrderDetail($id);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $this->paymentService->uploadProof($id, $request->file('proof_image'));

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}


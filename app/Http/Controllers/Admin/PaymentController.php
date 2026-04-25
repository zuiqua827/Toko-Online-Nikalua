<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    public function index(): View
    {
        $payments = Payment::with(['order.user'])
            ->where('status', Payment::STATUS_PENDING)
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(int $id): RedirectResponse
    {
        $this->paymentService->verifyPayment($id);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $this->paymentService->rejectPayment($id, $request->notes ?? '');

        return back()->with('success', 'Pembayaran ditolak.');
    }
}


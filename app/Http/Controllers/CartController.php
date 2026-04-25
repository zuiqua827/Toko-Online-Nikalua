<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        $coupon = session()->get('cart_coupon');
        $discount = 0;

        if ($coupon) {
            $couponModel = Coupon::where('code', $coupon['code'])->first();
            if ($couponModel && $couponModel->isValid($subtotal)) {
                $discount = $couponModel->calculateDiscount($subtotal);
            } else {
                session()->forget('cart_coupon');
                $coupon = null;
            }
        }

        $total = max(0, $subtotal - $discount);

        return view('pages.cart.index', compact('cart', 'subtotal', 'discount', 'total', 'coupon'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if (! $product->is_available || $product->stock < $request->quantity) {
            return back()->with('error', 'Produk tidak tersedia atau stok tidak mencukupi.');
        }

        $cart = session()->get('cart', []);
        $key  = $product->id;

        if (isset($cart[$key])) {
            $newQty = $cart[$key]['quantity'] + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
            }
            $cart[$key]['quantity'] = $newQty;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $product->price,
                'image'      => $product->image,
                'quantity'   => $request->quantity,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $product = Product::find($productId);
            if ($product && $request->quantity > $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok.');
            }
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $productId): RedirectResponse
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');
        session()->forget('cart_coupon');

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $coupon = Coupon::where('code', $request->code)->first();

        if (! $coupon) {
            return back()->with('error', 'Kode voucher tidak ditemukan.');
        }

        $cart = session()->get('cart', []);
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        if (! $coupon->isValid($subtotal)) {
            return back()->with('error', 'Voucher tidak valid atau syarat minimum pembelian tidak terpenuhi.');
        }

        session()->put('cart_coupon', [
            'code'   => $coupon->code,
            'type'   => $coupon->type,
            'value'  => $coupon->value,
        ]);

        return back()->with('success', "Voucher {$coupon->code} berhasil diterapkan.");
    }

    public function removeCoupon(): RedirectResponse
    {
        session()->forget('cart_coupon');
        return back()->with('success', 'Voucher dihapus.');
    }
}

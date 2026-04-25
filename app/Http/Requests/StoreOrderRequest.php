<?php

namespace App\Http\Requests;

use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'shipping_name'    => ['required', 'string', 'max:100'],
            'shipping_phone'   => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipment_method'  => ['required', 'in:' . implode(',', [
                Shipment::METHOD_INTERNAL,
                Shipment::METHOD_GOFOOD,
                Shipment::METHOD_SHOPEEFOOD,
            ])],
            'delivery_lat'     => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_lng'     => ['nullable', 'numeric', 'between:-180,180'],
            'payment_method'   => ['required', 'in:' . implode(',', [
                Payment::METHOD_TRANSFER,
                Payment::METHOD_CASH,
                Payment::METHOD_EWALLET,
            ])],
            'notes'            => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_name.required'    => 'Nama penerima wajib diisi.',
            'shipping_phone.required'   => 'Nomor telepon penerima wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipment_method.required'  => 'Metode pengiriman wajib dipilih.',
            'shipment_method.in'        => 'Metode pengiriman tidak valid.',
            'payment_method.required'   => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'         => 'Metode pembayaran tidak valid.',
        ];
    }
}


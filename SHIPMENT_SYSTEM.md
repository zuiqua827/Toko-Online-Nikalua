# Sistem Shipment — Nikalua

## Overview

Sistem pengiriman mendukung 3 metode:

1. **Delivery Internal** — perhitungan ongkir berbasis jarak (Rp 5.000/km)
2. **GoFood** — flat rate Rp 15.000 + redirect ke aplikasi GoFood
3. **ShopeeFood** — flat rate Rp 15.000 + redirect ke aplikasi ShopeeFood

---

## Flow Shipment

### 1. Checkout (User)

```
User memilih metode pengiriman di checkout:
├── internal  → input jarak (km) → JS hitung ongkir real-time
├── gofood    → flat rate Rp 15.000
└── shopeefood→ flat rate Rp 15.000

User submit order → OrderService.createOrder():
  ├── Simpan shipping_method & shipping_cost ke orders
  ├── Buat record shipment (status: preparing)
  ├── Payment.amount = subtotal + shipping_cost
  └── Commit transaction
```

### 2. Admin Processing

```
Admin melihat detail order:
├── Jika internal: input kurir + resi → update status → on_delivery
├── Jika gofood/shopeefood:
│   ├── Redirect ke aplikasi (simulasi URL)
│   └── Update status manual setelah driver pickup
└── Status shipment: preparing → on_delivery → delivered
```

### 3. User Tracking

```
User melihat detail pesanan:
├── Timeline order status
├── Info shipment: metode, kurir, resi, estimasi, jarak
└── Jika GoFood/ShopeeFood: tombol "Lacak di [Platform]"
```

---

## Database Schema

### orders (tambahan kolom)

| Field           | Type          | Keterangan                     |
| --------------- | ------------- | ------------------------------ |
| shipping_method | varchar(30)   | internal / gofood / shopeefood |
| shipping_cost   | decimal(12,2) | biaya ongkir                   |

### shipments (tambahan kolom)

| Field          | Type          | Keterangan                             |
| -------------- | ------------- | -------------------------------------- |
| method         | enum          | internal / gofood / shopeefood         |
| shipping_cost  | decimal(12,2) | biaya ongkir                           |
| distance_km    | decimal(8,2)  | jarak pengiriman (internal)            |
| estimated_time | varchar(50)   | estimasi waktu (contoh: "30–45 menit") |
| delivery_lat   | decimal(10,8) | koordinat lat                          |
| delivery_lng   | decimal(11,8) | koordinat lng                          |
| status         | enum          | preparing / on_delivery / delivered    |

---

## Relasi

```
Order ──1:1──► Shipment
Order ──1:1──► Payment (amount = subtotal + shipping_cost)
```

---

## Status Mapping

### Shipment Status

| Status      | Label            | Keterangan                    |
| ----------- | ---------------- | ----------------------------- |
| preparing   | Menyiapkan       | Pesanan sedang disiapkan      |
| on_delivery | Dalam Pengiriman | Kurir/driver sedang mengantar |
| delivered   | Terkirim         | Pesanan sudah diterima        |

### Order vs Shipment Flow

```
Order: pending → confirmed → processing → shipped → delivered
Ship:  preparing ──────────────────────► on_delivery ─► delivered
```

---

## Controller Logic

### OrderController@store

```php
$order = $this->orderService->createOrder($userId, $data, $cartItems);
// OrderService otomatis:
// 1. Hitung shipping_cost via ShipmentService
// 2. Simpan shipping_method & shipping_cost ke order
// 3. Buat record shipment
// 4. Set payment.amount = subtotal + shipping_cost
```

### ShipmentService

```php
calculateCost('internal', 3.5)  // Rp 17.500
calculateCost('gofood', null)   // Rp 15.000
estimateTime('internal', 3.5)   // "30–45 menit"
createForOrder($order, $data)   // buat shipment record
getExternalUrl('gofood', $order) // URL redirect simulasi
```

---

## Perhitungan Ongkir

### Internal Delivery

```
ongkir = max(1 km, jarak input) × Rp 5.000
Contoh: 3.5 km → 3.5 × 5.000 = Rp 17.500
```

### GoFood / ShopeeFood

```
ongkir = flat Rp 15.000 (tidak tergantung jarak)
```

---

## Keamanan

- Validasi `shipment_method` hanya menerima `internal`, `gofood`, `shopeefood`
- Koordinat lat/lng divalidasi range numerik (-90..90, -180..180)
- OrderService menggunakan DB::transaction untuk integritas data
- Stok dikembalikan saat cancel (sudah ada sebelumnya)

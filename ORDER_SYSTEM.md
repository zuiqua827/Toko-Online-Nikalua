# Sistem Order & Payment Nikalua

## 1. Flow Order (User)

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│  Produk     │────▶│   Cart      │────▶│  Checkout   │
│  (session)  │     │  (session)  │     │   (form)    │
└─────────────┘     └─────────────┘     └──────┬──────┘
                                               │
                                               ▼
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Selesai   │◀────│   Bayar     │◀────│   Order     │
│  (delivered)│     │  (payment)  │     │  (created)  │
└─────────────┘     └─────────────┘     └─────────────┘
```

### Detail Flow:

1. **Browse Produk** → User melihat produk di halaman produk
2. **Add to Cart** → `CartController@add` — simpan ke session
3. **Update/Qty/Remove** → `CartController@update/remove` — ubah session cart
4. **Checkout** → `OrderController@create` — tampilkan form dengan data cart
5. **Submit Order** → `OrderController@store` — validasi & simpan ke database
    - Buat record `orders` dengan status `pending`
    - Buat record `order_items` untuk setiap item
    - Buat record `payments` dengan status `unpaid`
    - Kurangi stok produk via `ProductRepository::updateStock`
    - Kosongkan session cart
6. **Pembayaran** → User upload bukti / bayar via Midtrans
7. **Verifikasi** → Admin verifikasi → status order jadi `confirmed`
8. **Pengiriman** → Admin input resi → status `shipped`
9. **Selesai** → User terima → status `delivered`

---

## 2. Flow Pembayaran

### Manual (Transfer Bank / E-Wallet):

```
User checkout ──▶ Pilih metode ──▶ Upload bukti ──▶ Menunggu verifikasi ──▶ Lunas
                                                    (pending)              (verified)
```

### COD:

```
User checkout ──▶ Pilih COD ──▶ Pesanan diproses ──▶ Bayar saat terima barang
```

### Midtrans (opsional):

```
User checkout ──▶ Pilih metode ──▶ Klik Bayar Midtrans ──▶ Popup Snap ──▶ Callback ──▶ Auto-verified
```

---

## 3. Database Schema

### orders

| Column           | Type          | Notes                                                         |
| ---------------- | ------------- | ------------------------------------------------------------- |
| id               | bigint PK     | Auto increment                                                |
| user_id          | bigint FK     | → users.id                                                    |
| order_number     | varchar(30)   | Unique, auto-generated                                        |
| status           | enum          | pending, confirmed, processing, shipped, delivered, cancelled |
| total_amount     | decimal(12,2) | Total pembayaran                                              |
| shipping_name    | varchar(100)  | Nama penerima                                                 |
| shipping_phone   | varchar(20)   | No HP                                                         |
| shipping_address | text          | Alamat lengkap                                                |
| notes            | text nullable | Catatan                                                       |
| created_at       | timestamp     |                                                               |
| updated_at       | timestamp     |                                                               |

### order_items

| Column       | Type               | Notes                          |
| ------------ | ------------------ | ------------------------------ |
| id           | bigint PK          |                                |
| order_id     | bigint FK          | → orders.id (CASCADE)          |
| product_id   | bigint FK nullable | → products.id (NULL on delete) |
| product_name | varchar(150)       | Snapshot nama                  |
| quantity     | int unsigned       | Jumlah                         |
| price        | decimal(12,2)      | Harga satuan                   |
| subtotal     | decimal(12,2)      | price × qty                    |

### payments

| Column      | Type               | Notes                             |
| ----------- | ------------------ | --------------------------------- |
| id          | bigint PK          |                                   |
| order_id    | bigint FK          | → orders.id (CASCADE)             |
| method      | enum               | bank_transfer, e_wallet, cash     |
| status      | enum               | unpaid, pending, verified, failed |
| amount      | decimal(12,2)      | Nominal                           |
| proof_image | varchar nullable   | Path bukti upload                 |
| paid_at     | timestamp nullable | Waktu verifikasi                  |
| notes       | text nullable      | Catatan admin                     |

---

## 4. Relasi

```
User 1───* Order 1───* OrderItem *───1 Product
            │
            1───1 Payment
            │
            1───1 Shipment
```

---

## 5. Status Mapping (User Request vs Database)

| User Request | Database Status | Keterangan                     |
| ------------ | --------------- | ------------------------------ |
| pending      | pending         | Menunggu pembayaran/konfirmasi |
| paid         | confirmed       | Pembayaran terverifikasi       |
| shipped      | shipped         | Dalam pengiriman               |
| completed    | delivered       | Pesanan selesai                |

---

## 6. Controller Logic

### CartController (Session-based)

| Method | Route             | Aksi                     |
| ------ | ----------------- | ------------------------ |
| index  | GET /cart         | Tampilkan cart           |
| add    | POST /cart/add    | Tambah produk ke session |
| update | PATCH /cart/{id}  | Ubah qty item            |
| remove | DELETE /cart/{id} | Hapus item dari cart     |
| clear  | DELETE /cart      | Kosongkan cart           |

### OrderController (User)

| Method             | Route                           | Aksi                                  |
| ------------------ | ------------------------------- | ------------------------------------- |
| index              | GET /orders                     | List pesanan user                     |
| create             | GET /orders/create              | Form checkout (dari session cart)     |
| store              | POST /orders                    | Simpan order + payment + kurangi stok |
| show               | GET /orders/{id}                | Detail order dengan timeline          |
| cancel             | PATCH /orders/{id}/cancel       | Batalkan + kembalikan stok            |
| uploadPaymentProof | POST /orders/{id}/payment-proof | Upload bukti pembayaran               |

### PaymentController (User)

| Method               | Route                               | Aksi                    |
| -------------------- | ----------------------------------- | ----------------------- |
| show                 | GET /payments/{payment}             | Detail pembayaran user  |
| snapToken            | POST /payments/{orderId}/snap-token | Generate Midtrans token |
| midtransNotification | POST /midtrans/notification         | Webhook callback        |
| midtransFinish       | GET /midtrans/finish                | Redirect sukses         |
| midtransError        | GET /midtrans/{error,unfinish}      | Redirect gagal          |

### Admin\PaymentController

| Method | Route                             | Aksi                            |
| ------ | --------------------------------- | ------------------------------- |
| index  | GET /admin/payments               | List pembayaran pending         |
| verify | PATCH /admin/payments/{id}/verify | Verifikasi + auto-confirm order |
| reject | PATCH /admin/payments/{id}/reject | Tolak dengan catatan            |

---

## 7. Services

### OrderService

- `createOrder(int $userId, array $data, array $cartItems)` — Transaction-safe order creation
- `cancelOrder(int $orderId)` — Cancel order, restore stock, update payment
- `getUserOrders(int $userId)` — Paginated user orders
- `getOrderDetail(int $orderId)` — With all relations
- `updateOrderStatus(int $id, string $status)` — Update status
- `getAllOrders()` / `getOrdersByStatus(string $status)` — Admin listings

### PaymentService

- `uploadProof(int $orderId, $file)` — Upload bukti pembayaran
- `verifyPayment(int $paymentId)` — Verify + auto-confirm order
- `rejectPayment(int $paymentId, string $notes)` — Reject payment

### MidtransService (optional)

- `getSnapToken(int $orderId, string $paymentMethod)` — Generate Snap token
- `handleNotification(array $payload)` — Verify signature & update status

---

## 8. Keamanan

- **Ownership check**: User hanya bisa melihat/membatalkan order sendiri
- **Admin middleware**: Route admin dilindungi `auth` + `admin`
- **CSRF protection**: Semua form POST/PATCH/DELETE
- **File validation**: Upload bukti hanya image, max 2MB
- **Midtrans signature**: Webhook diverifikasi dengan SHA512
- **Stock integrity**: Pengurangan/pengembalian stok dalam DB transaction

---

## 9. Konfigurasi Environment

```env
# Payment Driver: manual | midtrans
PAYMENT_DRIVER=manual

# Midtrans (opsional)
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_MERCHANT_ID=your_merchant_id
MIDTRANS_IS_PRODUCTION=false
```

---

## 10. Files Created/Modified

| File                                               | Aksi                                             |
| -------------------------------------------------- | ------------------------------------------------ |
| `app/Http/Controllers/OrderController.php`         | Overwrite — user order controller                |
| `app/Http/Controllers/PaymentController.php`       | New — user payment + Midtrans                    |
| `app/Http/Controllers/Admin/PaymentController.php` | New — admin payment verification                 |
| `app/Services/OrderService.php`                    | Edit — tambah cancelOrder, getOrdersByStatus     |
| `app/Services/PaymentService.php`                  | Existing — upload, verify, reject                |
| `app/Services/MidtransService.php`                 | New — Snap token & webhook handler               |
| `app/Repositories/ProductRepository.php`           | Edit — tambah restoreStock                       |
| `resources/views/orders/index.blade.php`           | New — daftar pesanan user                        |
| `resources/views/orders/show.blade.php`            | New — detail pesanan dengan timeline             |
| `resources/views/payments/show.blade.php`          | New — detail pembayaran user                     |
| `resources/views/admin/payments/index.blade.php`   | New — admin verifikasi pembayaran                |
| `routes/web.php`                                   | Edit — tambah payment routes + Midtrans webhooks |

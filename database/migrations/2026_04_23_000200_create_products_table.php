<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained()
                  ->restrictOnDelete(); // jangan hapus kategori bila masih ada produk

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable()->comment('Ditampilkan di card produk');

            $table->decimal('price', 12, 2)->comment('Harga normal');
            $table->decimal('discount_price', 12, 2)->nullable()->comment('Harga setelah diskon, null = tidak diskon');

            $table->string('image')->nullable()->comment('Path gambar utama');
            $table->json('gallery')->nullable()->comment('Array path gambar tambahan');

            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sold_count')->default(0)->comment('Jumlah terjual, untuk Best Seller');

            $table->boolean('is_active')->default(true)->comment('Tampil di toko');
            $table->boolean('is_best_seller')->default(false)->comment('Tandai sebagai Best Seller');
            $table->boolean('is_new')->default(false)->comment('Tandai sebagai Menu Baru');
            $table->boolean('is_featured')->default(false)->comment('Tampil di homepage');

            $table->timestamp('published_at')->nullable()->comment('Null = belum dipublish');

            $table->timestamps();
            $table->softDeletes();

            // Indexes untuk query yang sering digunakan
            $table->index(['is_active', 'is_best_seller']);
            $table->index(['is_active', 'is_new']);
            $table->index(['is_active', 'is_featured']);
            $table->index(['category_id', 'is_active']);
            $table->index('sold_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
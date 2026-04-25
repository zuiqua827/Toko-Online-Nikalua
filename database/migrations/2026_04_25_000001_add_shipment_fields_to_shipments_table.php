<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->enum('method', ['internal', 'gofood', 'shopeefood'])
                ->default('internal')
                ->after('order_id');
            $table->decimal('shipping_cost', 12, 2)
                ->default(0)
                ->after('tracking_number');
            $table->decimal('distance_km', 8, 2)
                ->nullable()
                ->after('shipping_cost');
            $table->string('estimated_time', 50)
                ->nullable()
                ->after('distance_km');
            $table->decimal('delivery_lat', 10, 8)
                ->nullable()
                ->after('estimated_time');
            $table->decimal('delivery_lng', 11, 8)
                ->nullable()
                ->after('delivery_lat');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'method',
                'shipping_cost',
                'distance_km',
                'estimated_time',
                'delivery_lat',
                'delivery_lng',
            ]);
        });
    }
};


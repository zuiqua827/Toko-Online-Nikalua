<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Map existing statuses to new values
        DB::table('shipments')->where('status', 'prepared')->update(['status' => 'preparing']);
        DB::table('shipments')->where('status', 'shipped')->update(['status' => 'on_delivery']);

        // Laravel does not support direct enum modification; recreate column
        Schema::table('shipments', function ($table) {
            $table->enum('status', ['preparing', 'on_delivery', 'delivered'])
                ->default('preparing')
                ->change();
        });
    }

    public function down(): void
    {
        DB::table('shipments')->where('status', 'preparing')->update(['status' => 'prepared']);
        DB::table('shipments')->where('status', 'on_delivery')->update(['status' => 'shipped']);

        Schema::table('shipments', function ($table) {
            $table->enum('status', ['prepared', 'shipped', 'delivered'])
                ->default('prepared')
                ->change();
        });
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('purchase_mode', 40)->default('one_off_purchase')->after('maximum_cart_quantity');
            $table->boolean('allow_multiple_bookings_per_day')->default(true)->after('purchase_mode');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('event_id')->nullable()->after('store_id');
            $table->unsignedBigInteger('ticket_id')->nullable()->after('event_id');
            $table->string('type', 40)->default('product')->after('order_type');
            $table->string('created_by', 20)->default('user')->after('type');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('event_id', 'orders_event_fk')->references('id')->on('planner_events')->nullOnDelete();
            $table->foreign('ticket_id', 'orders_ticket_fk')->references('id')->on('planner_event_ticket_types')->nullOnDelete();
        });

        DB::table('items')->whereNull('purchase_mode')->update([
            'purchase_mode' => 'one_off_purchase',
            'allow_multiple_bookings_per_day' => true,
        ]);

        DB::table('orders')->whereNull('type')->update([
            'type' => 'product',
            'created_by' => 'user',
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign('orders_event_fk');
            $table->dropForeign('orders_ticket_fk');
            $table->dropColumn(['event_id', 'ticket_id', 'type', 'created_by']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['purchase_mode', 'allow_multiple_bookings_per_day']);
        });
    }
};
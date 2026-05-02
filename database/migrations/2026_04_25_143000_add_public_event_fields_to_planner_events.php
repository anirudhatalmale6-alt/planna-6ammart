<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_events', 'event_description')) {
                $table->text('event_description')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('planner_events', 'public_event_category')) {
                $table->string('public_event_category')->nullable()->after('event_type');
            }
            if (! Schema::hasColumn('planner_events', 'ticket_price')) {
                $table->decimal('ticket_price', 12, 2)->nullable()->after('budget_amount');
            }
            if (! Schema::hasColumn('planner_events', 'ticket_sales_enabled')) {
                $table->boolean('ticket_sales_enabled')->default(false)->after('ticket_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $drops = [];
            foreach (['event_description', 'public_event_category', 'ticket_price', 'ticket_sales_enabled'] as $column) {
                if (Schema::hasColumn('planner_events', $column)) {
                    $drops[] = $column;
                }
            }
            if (! empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};

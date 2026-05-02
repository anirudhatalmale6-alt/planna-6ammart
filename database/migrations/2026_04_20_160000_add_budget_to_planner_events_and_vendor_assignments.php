<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $table->decimal('budget_amount', 12, 2)->default(2000000)->after('guest_capacity');
        });

        DB::table('planner_events')->where('budget_amount', '<=', 0)->update([
            'budget_amount' => 2000000,
        ]);

        Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
            $table->unsignedBigInteger('event_service_vendor_id')->nullable()->after('vendor_id');
        });
    }

    public function down(): void
    {
        Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
            $table->dropColumn('event_service_vendor_id');
        });

        Schema::table('planner_events', function (Blueprint $table) {
            $table->dropColumn('budget_amount');
        });
    }
};
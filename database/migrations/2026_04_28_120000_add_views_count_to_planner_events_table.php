<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_events', 'views_count')) {
                $table->unsignedBigInteger('views_count')->default(0)->after('ticket_sales_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (Schema::hasColumn('planner_events', 'views_count')) {
                $table->dropColumn('views_count');
            }
        });
    }
};
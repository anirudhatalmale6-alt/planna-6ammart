<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_events', 'gallery')) {
                $table->json('gallery')->nullable()->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (Schema::hasColumn('planner_events', 'gallery')) {
                $table->dropColumn('gallery');
            }
        });
    }
};
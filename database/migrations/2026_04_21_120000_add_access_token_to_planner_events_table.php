<?php

use App\Models\PlannerEvent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $table->string('access_token', 64)->nullable()->unique()->after('notes');
        });

        DB::table('planner_events')
            ->where('event_type', 'private')
            ->whereNull('access_token')
            ->orderBy('id')
            ->lazy()
            ->each(function ($event) {
                DB::table('planner_events')
                    ->where('id', $event->id)
                    ->update(['access_token' => PlannerEvent::generateAccessToken()]);
            });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $table->dropUnique(['access_token']);
            $table->dropColumn('access_token');
        });
    }
};
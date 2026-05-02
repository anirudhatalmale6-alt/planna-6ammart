<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        $usedSlugs = [];

        $events = DB::table('planner_events')
            ->select('id', 'title')
            ->orderBy('id')
            ->get();

        foreach ($events as $event) {
            $baseSlug = Str::slug((string) $event->title);
            if ($baseSlug === '') {
                $baseSlug = 'event';
            }

            $slug = $baseSlug;
            $suffix = 2;

            while (in_array($slug, $usedSlugs, true)) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            $usedSlugs[] = $slug;

            DB::table('planner_events')
                ->where('id', $event->id)
                ->update(['slug' => $slug]);
        }

        Schema::table('planner_events', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};

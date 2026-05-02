<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('planners', 'slug')) {
            return;
        }

        $existingSlugs = DB::table('planners')
            ->whereNotNull('slug')
            ->pluck('slug')
            ->filter()
            ->values()
            ->all();

        DB::table('planners')
            ->whereNull('slug')
            ->orWhere('slug', '')
            ->orderBy('id')
            ->get()
            ->each(function ($planner) use (&$existingSlugs) {
                $baseSlug = Str::slug($planner->company_name ?: trim(($planner->f_name ?? '') . ' ' . ($planner->l_name ?? '')) ?: 'planner');
                $baseSlug = $baseSlug !== '' ? $baseSlug : 'planner';
                $slug = $baseSlug;
                $suffix = 2;

                while (in_array($slug, $existingSlugs, true)) {
                    $slug = $baseSlug . '-' . $suffix;
                    $suffix++;
                }

                $existingSlugs[] = $slug;

                DB::table('planners')->where('id', $planner->id)->update([
                    'slug' => $slug,
                ]);
            });
    }

    public function down(): void
    {
    }
};
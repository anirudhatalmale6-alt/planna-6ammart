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
        Schema::table('planners', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('company_name');
            $table->text('specialties')->nullable()->after('bio');
            $table->text('service_areas')->nullable()->after('specialties');
            $table->string('profile_image')->nullable()->after('image');
            $table->decimal('rating', 3, 2)->default(0)->after('profile_image');
            $table->boolean('is_featured')->default(false)->after('rating');
        });

        $existingSlugs = [];

        DB::table('planners')->orderBy('id')->get()->each(function ($planner) use (&$existingSlugs) {
            $baseSlug = Str::slug($planner->company_name ?: trim(($planner->f_name ?? '') . ' ' . ($planner->l_name ?? '')) ?: 'planner');
            $baseSlug = $baseSlug !== '' ? $baseSlug : 'planner';
            $slug = $baseSlug;
            $suffix = 2;

            while (in_array($slug, $existingSlugs, true) || DB::table('planners')->where('slug', $slug)->where('id', '!=', $planner->id)->exists()) {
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
        Schema::table('planners', function (Blueprint $table) {
            $table->dropColumn(['slug', 'specialties', 'service_areas', 'profile_image', 'rating', 'is_featured']);
        });
    }
};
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
        Schema::create('event_service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $categories = [
            ['name' => 'MC', 'description' => 'Masters of ceremony, hosts, anchors, and presenters.'],
            ['name' => 'DJ', 'description' => 'DJs, live music coordinators, and sound entertainment vendors.'],
            ['name' => 'Caterer', 'description' => 'Food, drinks, buffet, and hospitality providers.'],
            ['name' => 'Event Hall', 'description' => 'Venues, halls, and event spaces.'],
            ['name' => 'Decorator', 'description' => 'Decor, floral design, and styling vendors.'],
            ['name' => 'Photographer', 'description' => 'Photography, videography, and content production providers.'],
        ];

        DB::table('event_service_categories')->insert(array_map(function (array $category, int $index) {
            return [
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'sort_order' => $index + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $categories, array_keys($categories)));
    }

    public function down(): void
    {
        Schema::dropIfExists('event_service_categories');
    }
};
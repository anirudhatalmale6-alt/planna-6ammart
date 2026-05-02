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
        Schema::table('event_service_vendors', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('vendor_id')->unique();
        });

        DB::table('event_service_vendors')->orderBy('id')->get()->each(function ($catalogVendor) {
            $baseSlug = Str::slug($catalogVendor->vendor_name ?: 'vendor');
            $baseSlug = $baseSlug !== '' ? $baseSlug : 'vendor';
            $slug = $baseSlug;
            $suffix = 2;

            while (DB::table('event_service_vendors')->where('slug', $slug)->where('id', '!=', $catalogVendor->id)->exists()) {
                $slug = $baseSlug . '-' . $suffix;
                $suffix++;
            }

            DB::table('event_service_vendors')->where('id', $catalogVendor->id)->update(['slug' => $slug]);
        });
    }

    public function down(): void
    {
        Schema::table('event_service_vendors', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
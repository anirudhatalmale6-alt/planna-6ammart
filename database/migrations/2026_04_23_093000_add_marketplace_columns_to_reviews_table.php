<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('reviewable_type')->nullable()->after('store_id');
            $table->unsignedBigInteger('reviewable_id')->nullable()->after('reviewable_type');
            $table->index(['reviewable_type', 'reviewable_id'], 'reviews_reviewable_index');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('reviews_reviewable_index');
            $table->dropColumn(['reviewable_type', 'reviewable_id']);
        });
    }
};
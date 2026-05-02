<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gift_products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price', 24, 2)->default(0);
            $table->string('image')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
        // Add reference to gift_products in planner_event_gifts
        Schema::table('planner_event_gifts', function (Blueprint $table) {
            $table->foreignId('gift_product_id')->nullable()->constrained('gift_products')->nullOnDelete();
            $table->dropColumn(['title', 'description', 'image']);
        });
    }

    public function down(): void
    {
        Schema::table('planner_event_gifts', function (Blueprint $table) {
            $table->dropForeign(['gift_product_id']);
            $table->dropColumn('gift_product_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
        });
        Schema::dropIfExists('gift_products');
    }
};

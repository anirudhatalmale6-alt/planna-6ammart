<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->decimal('price', 24, 2)->default(0);
            $table->string('billing_cycle')->default('monthly');
            $table->unsignedInteger('duration_days')->default(30);
            $table->unsignedInteger('event_limit')->nullable();
            $table->unsignedInteger('featured_event_limit')->nullable();
            $table->decimal('ticket_commission_percentage', 5, 2)->nullable();
            $table->boolean('listing_fee_waiver')->default(false);
            $table->boolean('priority_support')->default(false);
            $table->boolean('is_active')->default(true);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_subscription_plans');
    }
};
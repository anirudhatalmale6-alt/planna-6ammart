<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_id')->constrained()->cascadeOnDelete();
            $table->foreignId('planner_subscription_plan_id')->constrained('planner_subscription_plans')->cascadeOnDelete();
            $table->string('status')->default('active');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->boolean('auto_renew')->default(false);
            $table->decimal('amount_paid', 24, 2)->default(0);
            $table->string('currency', 10)->default('NGN');
            $table->foreignId('activated_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('cancelled_by_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('notes')->nullable();
            $table->json('snapshot')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_subscriptions');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_monetization_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_id');
            $table->foreignId('planner_event_id')->nullable();
            $table->foreignId('planner_subscription_id')->nullable();
            $table->foreignId('order_id')->nullable();
            $table->foreignId('created_by_admin_id')->nullable();
            $table->string('transaction_type');
            $table->string('reference')->nullable();
            $table->decimal('gross_amount', 24, 2)->default(0);
            $table->decimal('fee_amount', 24, 2)->default(0);
            $table->decimal('net_amount', 24, 2)->default(0);
            $table->string('currency', 10)->default('NGN');
            $table->string('status')->default('pending');
            $table->json('meta')->nullable();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();

            $table->foreign('planner_id', 'pmt_planner_fk')->references('id')->on('planners')->cascadeOnDelete();
            $table->foreign('planner_event_id', 'pmt_event_fk')->references('id')->on('planner_events')->nullOnDelete();
            $table->foreign('planner_subscription_id', 'pmt_sub_fk')->references('id')->on('planner_subscriptions')->nullOnDelete();
            $table->foreign('order_id', 'pmt_order_fk')->references('id')->on('orders')->nullOnDelete();
            $table->foreign('created_by_admin_id', 'pmt_admin_fk')->references('id')->on('admins')->nullOnDelete();

            $table->index(['transaction_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_monetization_transactions');
    }
};
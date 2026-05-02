<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_hire_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('planner_client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('planner_event_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('pending');
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->string('event_title');
            $table->string('event_type')->nullable();
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('guest_capacity')->nullable();
            $table->decimal('budget_amount', 12, 2)->nullable();
            $table->text('message')->nullable();
            $table->timestamps();

            $table->index(['planner_id', 'status']);
            $table->index(['contact_email', 'planner_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_hire_requests');
    }
};
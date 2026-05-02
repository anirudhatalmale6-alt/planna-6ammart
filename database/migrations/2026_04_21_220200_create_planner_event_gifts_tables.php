<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clean up partial tables if a previous migration attempt failed mid-run.
        Schema::dropIfExists('planner_event_gift_contributions');
        Schema::dropIfExists('planner_event_gifts');

        Schema::create('planner_event_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('target_amount', 24, 2)->default(0);
            $table->decimal('pledged_amount', 24, 2)->default(0);
            $table->string('contribution_mode')->default('both');
            $table->string('status')->default('active');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('planner_event_gift_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_gift_id')->constrained('planner_event_gifts')->cascadeOnDelete();
            $table->unsignedBigInteger('planner_event_attendee_id')->nullable();
            $table->foreign('planner_event_attendee_id', 'pegc_attendee_fk')
                ->references('id')
                ->on('planner_event_attendees')
                ->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('contributor_name');
            $table->string('contributor_email')->nullable();
            $table->decimal('amount', 24, 2)->default(0);
            $table->string('status')->default('confirmed');
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_gift_contributions');
        Schema::dropIfExists('planner_event_gifts');
    }
};
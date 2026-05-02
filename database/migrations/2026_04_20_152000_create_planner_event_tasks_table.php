<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_event_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('planner_event_milestone_id')->constrained('planner_event_milestones')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('pending');
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->date('due_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_tasks');
    }
};
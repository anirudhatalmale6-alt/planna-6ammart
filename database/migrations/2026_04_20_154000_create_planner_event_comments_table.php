<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_event_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('planner_event_owner_id')->nullable()->constrained('planner_event_owners')->nullOnDelete();
            $table->string('commentable_type');
            $table->unsignedBigInteger('commentable_id');
            $table->string('author_type')->default('owner');
            $table->string('author_name');
            $table->text('body')->nullable();
            $table->string('approval_action')->default('comment');
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id'], 'planner_event_commentable_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_comments');
    }
};
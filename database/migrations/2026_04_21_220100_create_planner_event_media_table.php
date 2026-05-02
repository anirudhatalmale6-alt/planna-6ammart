<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_event_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('planner_event_attendee_id')->nullable()->constrained('planner_event_attendees')->nullOnDelete();
            $table->foreignId('planner_event_owner_id')->nullable()->constrained('planner_event_owners')->nullOnDelete();
            $table->string('uploaded_by_type')->default('planner');
            $table->string('uploaded_by_name')->nullable();
            $table->string('uploaded_by_email')->nullable();
            $table->string('file_name');
            $table->string('media_type')->default('image');
            $table->string('mime_type')->nullable();
            $table->string('caption')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['planner_event_id', 'is_approved']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_media');
    }
};
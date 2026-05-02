<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_event_owners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('relationship_label')->default('event owner');
            $table->string('status')->default('pending');
            $table->string('access_token')->unique();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();

            $table->unique(['planner_event_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_owners');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_id')->constrained()->cascadeOnDelete();
            $table->foreignId('planner_client_id')->nullable()->constrained('planner_clients')->nullOnDelete();
            $table->string('title');
            $table->string('event_type')->default('private');
            $table->string('status')->default('draft');
            $table->date('event_date')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('guest_capacity')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_events');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_event_ticket_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('planner_event_package_id')->nullable()->constrained('planner_event_packages')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_event_ticket_types');
    }
};
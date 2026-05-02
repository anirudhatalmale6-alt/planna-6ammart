<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planner_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('planner_id')->constrained('planners')->cascadeOnDelete();
            $table->string('media_url');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('planner_portfolios');
    }
};
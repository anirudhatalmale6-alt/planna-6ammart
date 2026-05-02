<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('private_event_plans', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->string('event_type')->default('private');
            $table->json('brief')->nullable();
            $table->json('statuses')->nullable();
            $table->timestamps();

            $table->index(['event_type', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_event_plans');
    }
};
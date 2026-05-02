<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('f_name');
            $table->string('l_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->string('image')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('login_remember_token', 100)->nullable();
            $table->boolean('status')->default(1);
            $table->boolean('is_logged_in')->default(0);
            $table->timestamp('last_logged_in_at')->nullable();
            $table->timestamps();
        });

        DB::table('data_settings')->updateOrInsert(
            ['key' => 'planner_login_url', 'type' => 'login_planner'],
            ['value' => 'login_planner']
        );
    }

    public function down(): void
    {
        DB::table('data_settings')->where(['key' => 'planner_login_url', 'type' => 'login_planner'])->delete();
        Schema::dropIfExists('planners');
    }
};
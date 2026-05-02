<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planners', function (Blueprint $table) {
            $table->string('company_name')->nullable()->after('l_name');
            $table->string('address')->nullable()->after('phone');
            $table->string('website')->nullable()->after('address');
            $table->text('bio')->nullable()->after('website');
            $table->unsignedInteger('experience_years')->default(0)->after('bio');
            $table->string('login_medium')->default('manual')->after('password');
            $table->string('social_id')->nullable()->after('login_medium');
            $table->string('temp_token')->nullable()->after('social_id');
            $table->boolean('is_email_verified')->default(0)->after('status');
            $table->timestamp('onboarding_completed_at')->nullable()->after('last_logged_in_at');
        });
    }

    public function down(): void
    {
        Schema::table('planners', function (Blueprint $table) {
            $table->dropColumn([
                'company_name',
                'address',
                'website',
                'bio',
                'experience_years',
                'login_medium',
                'social_id',
                'temp_token',
                'is_email_verified',
                'onboarding_completed_at',
            ]);
        });
    }
};
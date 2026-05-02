<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planners', function (Blueprint $table) {
            $table->string('identity_type')->nullable()->after('experience_years');
            $table->string('identity_number')->nullable()->after('identity_type');
            $table->json('kyc_documents')->nullable()->after('identity_number');
            $table->string('kyc_status')->default('not_submitted')->after('kyc_documents');
            $table->timestamp('kyc_submitted_at')->nullable()->after('kyc_status');
            $table->timestamp('kyc_verified_at')->nullable()->after('kyc_submitted_at');
            $table->text('kyc_notes')->nullable()->after('kyc_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('planners', function (Blueprint $table) {
            $table->dropColumn([
                'identity_type',
                'identity_number',
                'kyc_documents',
                'kyc_status',
                'kyc_submitted_at',
                'kyc_verified_at',
                'kyc_notes',
            ]);
        });
    }
};
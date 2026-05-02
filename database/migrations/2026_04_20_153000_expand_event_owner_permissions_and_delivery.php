<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_event_owners', function (Blueprint $table) {
            $table->string('owner_role')->default('client')->after('relationship_label');
            $table->json('permissions')->nullable()->after('owner_role');
            $table->json('delivery_channels')->nullable()->after('access_token');
            $table->timestamp('email_sent_at')->nullable()->after('delivery_channels');
            $table->timestamp('whatsapp_sent_at')->nullable()->after('email_sent_at');
        });

        Schema::table('planner_event_milestones', function (Blueprint $table) {
            $table->string('approval_status')->default('pending')->after('status');
            $table->foreignId('approved_by_owner_id')->nullable()->after('approval_status')->constrained('planner_event_owners')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by_owner_id');
        });

        Schema::table('planner_event_tasks', function (Blueprint $table) {
            $table->string('approval_status')->default('pending')->after('status');
            $table->foreignId('approved_by_owner_id')->nullable()->after('approval_status')->constrained('planner_event_owners')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by_owner_id');
        });
    }

    public function down(): void
    {
        Schema::table('planner_event_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by_owner_id');
            $table->dropColumn(['approval_status', 'approved_at']);
        });

        Schema::table('planner_event_milestones', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by_owner_id');
            $table->dropColumn(['approval_status', 'approved_at']);
        });

        Schema::table('planner_event_owners', function (Blueprint $table) {
            $table->dropColumn(['owner_role', 'permissions', 'delivery_channels', 'email_sent_at', 'whatsapp_sent_at']);
        });
    }
};
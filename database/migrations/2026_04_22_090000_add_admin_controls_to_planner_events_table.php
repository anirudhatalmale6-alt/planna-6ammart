<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_events', 'approval_status')) {
                $table->string('approval_status')->default('approved')->after('status');
            }

            if (! Schema::hasColumn('planner_events', 'approval_notes')) {
                $table->text('approval_notes')->nullable()->after('approval_status');
            }

            if (! Schema::hasColumn('planner_events', 'reviewed_by_admin_id')) {
                $table->foreignId('reviewed_by_admin_id')->nullable()->after('approval_notes')->constrained('admins')->nullOnDelete();
            }

            if (! Schema::hasColumn('planner_events', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by_admin_id');
            }

            if (! Schema::hasColumn('planner_events', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('reviewed_at');
            }

            if (! Schema::hasColumn('planner_events', 'featured_by_admin_id')) {
                $table->foreignId('featured_by_admin_id')->nullable()->after('is_featured')->constrained('admins')->nullOnDelete();
            }

            if (! Schema::hasColumn('planner_events', 'featured_at')) {
                $table->timestamp('featured_at')->nullable()->after('featured_by_admin_id');
            }

            if (! Schema::hasColumn('planner_events', 'listing_fee_amount')) {
                $table->decimal('listing_fee_amount', 24, 2)->default(0)->after('featured_at');
            }

            if (! Schema::hasColumn('planner_events', 'listing_fee_status')) {
                $table->string('listing_fee_status')->default('waived')->after('listing_fee_amount');
            }

            if (! Schema::hasColumn('planner_events', 'listing_fee_paid_at')) {
                $table->timestamp('listing_fee_paid_at')->nullable()->after('listing_fee_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            foreach (['featured_by_admin_id', 'reviewed_by_admin_id'] as $column) {
                if (Schema::hasColumn('planner_events', $column)) {
                    $table->dropConstrainedForeignId($column);
                }
            }

            $drops = [];
            foreach ([
                'approval_status',
                'approval_notes',
                'reviewed_at',
                'is_featured',
                'featured_at',
                'listing_fee_amount',
                'listing_fee_status',
                'listing_fee_paid_at',
            ] as $column) {
                if (Schema::hasColumn('planner_events', $column)) {
                    $drops[] = $column;
                }
            }

            if ($drops) {
                $table->dropColumn($drops);
            }
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('planner_events', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_events', 'shared_gallery_enabled')) {
                $table->boolean('shared_gallery_enabled')->default(false)->after('gallery');
            }

            if (! Schema::hasColumn('planner_events', 'allow_attendee_gallery_uploads')) {
                $table->boolean('allow_attendee_gallery_uploads')->default(true)->after('shared_gallery_enabled');
            }

            if (! Schema::hasColumn('planner_events', 'gift_registry_enabled')) {
                $table->boolean('gift_registry_enabled')->default(false)->after('allow_attendee_gallery_uploads');
            }

            if (! Schema::hasColumn('planner_events', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('location');
            }

            if (! Schema::hasColumn('planner_events', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        Schema::table('planner_event_attendees', function (Blueprint $table) {
            if (! Schema::hasColumn('planner_event_attendees', 'order_id')) {
                $table->foreignId('order_id')->nullable()->after('planner_event_ticket_type_id')->constrained('orders')->nullOnDelete();
            }

            if (! Schema::hasColumn('planner_event_attendees', 'registered_by_user_id')) {
                $table->foreignId('registered_by_user_id')->nullable()->after('order_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('planner_event_attendees', 'seat_index')) {
                $table->unsignedInteger('seat_index')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('planner_event_attendees', 'profile_completed')) {
                $table->boolean('profile_completed')->default(false)->after('status');
            }

            if (! Schema::hasColumn('planner_event_attendees', 'registration_completed_at')) {
                $table->timestamp('registration_completed_at')->nullable()->after('profile_completed');
            }
        });

        Schema::table('planners', function (Blueprint $table) {
            if (! Schema::hasColumn('planners', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address');
            }

            if (! Schema::hasColumn('planners', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        Schema::table('event_service_vendors', function (Blueprint $table) {
            if (! Schema::hasColumn('event_service_vendors', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('service_location');
            }

            if (! Schema::hasColumn('event_service_vendors', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('event_service_vendors', function (Blueprint $table) {
            $drops = [];

            if (Schema::hasColumn('event_service_vendors', 'longitude')) {
                $drops[] = 'longitude';
            }

            if (Schema::hasColumn('event_service_vendors', 'latitude')) {
                $drops[] = 'latitude';
            }

            if ($drops) {
                $table->dropColumn($drops);
            }
        });

        Schema::table('planners', function (Blueprint $table) {
            $drops = [];

            if (Schema::hasColumn('planners', 'longitude')) {
                $drops[] = 'longitude';
            }

            if (Schema::hasColumn('planners', 'latitude')) {
                $drops[] = 'latitude';
            }

            if ($drops) {
                $table->dropColumn($drops);
            }
        });

        Schema::table('planner_event_attendees', function (Blueprint $table) {
            if (Schema::hasColumn('planner_event_attendees', 'registered_by_user_id')) {
                $table->dropConstrainedForeignId('registered_by_user_id');
            }

            if (Schema::hasColumn('planner_event_attendees', 'order_id')) {
                $table->dropConstrainedForeignId('order_id');
            }

            $drops = [];
            foreach (['seat_index', 'profile_completed', 'registration_completed_at'] as $column) {
                if (Schema::hasColumn('planner_event_attendees', $column)) {
                    $drops[] = $column;
                }
            }

            if ($drops) {
                $table->dropColumn($drops);
            }
        });

        Schema::table('planner_events', function (Blueprint $table) {
            $drops = [];
            foreach (['shared_gallery_enabled', 'allow_attendee_gallery_uploads', 'gift_registry_enabled', 'latitude', 'longitude'] as $column) {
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
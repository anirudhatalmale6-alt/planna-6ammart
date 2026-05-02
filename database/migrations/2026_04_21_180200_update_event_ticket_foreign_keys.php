<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->dropForeign('orders_ticket_fk');
            } catch (Throwable $exception) {
                try {
                    $table->dropForeign(['ticket_id']);
                } catch (Throwable $innerException) {
                }
            }

            $table->foreign('ticket_id', 'orders_ticket_fk')->references('id')->on('event_tickets')->nullOnDelete();
        });

        Schema::table('planner_event_attendees', function (Blueprint $table) {
            try {
                $table->dropForeign(['planner_event_ticket_type_id']);
            } catch (Throwable $exception) {
            }

            $table->foreign('planner_event_ticket_type_id')->references('id')->on('event_tickets')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            try {
                $table->dropForeign('orders_ticket_fk');
            } catch (Throwable $exception) {
            }

            $table->foreign('ticket_id', 'orders_ticket_fk')->references('id')->on('planner_event_ticket_types')->nullOnDelete();
        });

        Schema::table('planner_event_attendees', function (Blueprint $table) {
            try {
                $table->dropForeign(['planner_event_ticket_type_id']);
            } catch (Throwable $exception) {
            }

            $table->foreign('planner_event_ticket_type_id')->references('id')->on('planner_event_ticket_types')->nullOnDelete();
        });
    }
};
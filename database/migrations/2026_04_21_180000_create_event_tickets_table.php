<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('planner_events')->cascadeOnDelete();
            $table->foreignId('planner_event_package_id')->nullable()->constrained('planner_event_packages')->nullOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->decimal('price', 24, 2)->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('sold')->default(0);
            $table->timestamp('sale_start')->nullable();
            $table->timestamp('sale_end')->nullable();
            $table->string('status')->default('live');
            $table->timestamps();
        });

        if (Schema::hasTable('planner_event_ticket_types')) {
            $eventDates = DB::table('planner_events')->pluck('event_date', 'id');
            $legacyTickets = DB::table('planner_event_ticket_types')->orderBy('id')->get();

            foreach ($legacyTickets as $ticket) {
                DB::table('event_tickets')->insert([
                    'id' => $ticket->id,
                    'event_id' => $ticket->planner_event_id,
                    'planner_event_package_id' => $ticket->planner_event_package_id,
                    'name' => $ticket->name,
                    'description' => $ticket->description,
                    'price' => $ticket->price,
                    'quantity' => $ticket->quantity,
                    'sold' => DB::table('planner_event_attendees')->where('planner_event_ticket_type_id', $ticket->id)->count(),
                    'sale_start' => $ticket->created_at,
                    'sale_end' => $eventDates[$ticket->planner_event_id] ?? null,
                    'status' => $ticket->status ?: 'live',
                    'created_at' => $ticket->created_at,
                    'updated_at' => $ticket->updated_at,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_tickets');
    }
};
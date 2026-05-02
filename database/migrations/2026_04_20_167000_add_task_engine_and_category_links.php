<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('event_service_vendors', 'event_service_category_id') || !Schema::hasColumn('event_service_vendors', 'rating')) {
            Schema::table('event_service_vendors', function (Blueprint $table) {
                if (!Schema::hasColumn('event_service_vendors', 'event_service_category_id')) {
                    $table->unsignedBigInteger('event_service_category_id')->nullable()->after('vendor_id');
                }
                if (!Schema::hasColumn('event_service_vendors', 'rating')) {
                    $table->decimal('rating', 3, 2)->default(4.00)->after('maximum_price');
                }
            });
        }

        if (!Schema::hasColumn('planner_event_tasks', 'task_name') || !Schema::hasColumn('planner_event_tasks', 'event_service_category_id') || !Schema::hasColumn('planner_event_tasks', 'min_price') || !Schema::hasColumn('planner_event_tasks', 'max_price') || !Schema::hasColumn('planner_event_tasks', 'is_completed') || !Schema::hasColumn('planner_event_tasks', 'planner_event_vendor_assignment_id')) {
            Schema::table('planner_event_tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('planner_event_tasks', 'task_name')) {
                    $table->string('task_name')->nullable()->after('planner_event_milestone_id');
                }
                if (!Schema::hasColumn('planner_event_tasks', 'event_service_category_id')) {
                    $table->unsignedBigInteger('event_service_category_id')->nullable()->after('task_name');
                }
                if (!Schema::hasColumn('planner_event_tasks', 'min_price')) {
                    $table->decimal('min_price', 12, 2)->nullable()->after('due_date');
                }
                if (!Schema::hasColumn('planner_event_tasks', 'max_price')) {
                    $table->decimal('max_price', 12, 2)->nullable()->after('min_price');
                }
                if (!Schema::hasColumn('planner_event_tasks', 'is_completed')) {
                    $table->boolean('is_completed')->default(false)->after('max_price');
                }
                if (!Schema::hasColumn('planner_event_tasks', 'planner_event_vendor_assignment_id')) {
                    $table->unsignedBigInteger('planner_event_vendor_assignment_id')->nullable()->after('is_completed');
                }
            });
        }

        if (!Schema::hasColumn('planner_event_vendor_assignments', 'planner_event_task_id') || !Schema::hasColumn('planner_event_vendor_assignments', 'event_service_category_id')) {
            Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
                if (!Schema::hasColumn('planner_event_vendor_assignments', 'planner_event_task_id')) {
                    $table->unsignedBigInteger('planner_event_task_id')->nullable()->after('planner_event_id');
                }
                if (!Schema::hasColumn('planner_event_vendor_assignments', 'event_service_category_id')) {
                    $table->unsignedBigInteger('event_service_category_id')->nullable()->after('event_service_vendor_id');
                }
            });
        }

        $this->addForeignIfMissing('event_service_vendors', 'event_service_category_id', 'esv_category_fk', 'event_service_categories');
        $this->addForeignIfMissing('planner_event_tasks', 'event_service_category_id', 'pet_category_fk', 'event_service_categories');
        $this->addForeignIfMissing('planner_event_tasks', 'planner_event_vendor_assignment_id', 'pet_assignment_fk', 'planner_event_vendor_assignments');
        $this->addForeignIfMissing('planner_event_vendor_assignments', 'planner_event_task_id', 'peva_task_fk', 'planner_event_tasks');
        $this->addForeignIfMissing('planner_event_vendor_assignments', 'event_service_category_id', 'peva_category_fk', 'event_service_categories');

        $categoryMap = DB::table('event_service_categories')->pluck('id', 'name');

        DB::table('event_service_vendors')->orderBy('id')->get()->each(function ($vendor) use ($categoryMap) {
            DB::table('event_service_vendors')
                ->where('id', $vendor->id)
                ->update([
                    'event_service_category_id' => $categoryMap[$vendor->service_category] ?? null,
                    'rating' => 4.20,
                ]);
        });

        DB::table('planner_event_tasks')->orderBy('id')->get()->each(function ($task) {
            DB::table('planner_event_tasks')
                ->where('id', $task->id)
                ->update([
                    'task_name' => $task->title,
                    'is_completed' => $task->status === 'completed' || (int) $task->completion_percentage >= 100,
                ]);
        });

        DB::table('planner_event_vendor_assignments')->orderBy('id')->get()->each(function ($assignment) use ($categoryMap) {
            DB::table('planner_event_vendor_assignments')
                ->where('id', $assignment->id)
                ->update([
                    'event_service_category_id' => $categoryMap[$assignment->service_category] ?? null,
                ]);
        });
    }

    public function down(): void
    {
        $this->dropForeignIfExists('planner_event_vendor_assignments', 'peva_task_fk');
        $this->dropForeignIfExists('planner_event_vendor_assignments', 'peva_category_fk');
        $this->dropForeignIfExists('planner_event_tasks', 'pet_category_fk');
        $this->dropForeignIfExists('planner_event_tasks', 'pet_assignment_fk');
        $this->dropForeignIfExists('event_service_vendors', 'esv_category_fk');

        Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
            if (Schema::hasColumn('planner_event_vendor_assignments', 'planner_event_task_id')) {
                $table->dropColumn('planner_event_task_id');
            }
            if (Schema::hasColumn('planner_event_vendor_assignments', 'event_service_category_id')) {
                $table->dropColumn('event_service_category_id');
            }
        });

        Schema::table('planner_event_tasks', function (Blueprint $table) {
            foreach (['event_service_category_id', 'planner_event_vendor_assignment_id', 'task_name', 'min_price', 'max_price', 'is_completed'] as $column) {
                if (Schema::hasColumn('planner_event_tasks', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('event_service_vendors', function (Blueprint $table) {
            if (Schema::hasColumn('event_service_vendors', 'event_service_category_id')) {
                $table->dropColumn('event_service_category_id');
            }
            if (Schema::hasColumn('event_service_vendors', 'rating')) {
                $table->dropColumn('rating');
            }
        });
    }

    private function addForeignIfMissing(string $table, string $column, string $constraintName, string $referenceTable): void
    {
        $databaseName = DB::connection()->getDatabaseName();
        $exists = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', $column)
            ->where('CONSTRAINT_NAME', $constraintName)
            ->exists();

        if ($exists) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($column, $constraintName, $referenceTable) {
            $tableBlueprint->foreign($column, $constraintName)->references('id')->on($referenceTable)->nullOnDelete();
        });
    }

    private function dropForeignIfExists(string $table, string $constraintName): void
    {
        $databaseName = DB::connection()->getDatabaseName();
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraintName)
            ->exists();

        if (!$exists) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($constraintName) {
            $tableBlueprint->dropForeign($constraintName);
        });
    }
};
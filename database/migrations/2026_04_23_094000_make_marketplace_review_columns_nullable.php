<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE reviews MODIFY item_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE reviews MODIFY module_id BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('UPDATE reviews SET item_id = 0 WHERE item_id IS NULL');
        DB::statement('UPDATE reviews SET module_id = 0 WHERE module_id IS NULL');
        DB::statement('ALTER TABLE reviews MODIFY item_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE reviews MODIFY module_id BIGINT UNSIGNED NOT NULL');
    }
};
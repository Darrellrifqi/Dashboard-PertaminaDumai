<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE log_data MODIFY COLUMN type ENUM('DAMAGE', 'OPERATION', 'MAINTENANCE') NOT NULL");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE log_data MODIFY COLUMN type ENUM('DAMAGE', 'MAINTENANCE') NOT NULL");
        }
    }
};

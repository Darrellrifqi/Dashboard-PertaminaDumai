<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_components', function (Blueprint $table) {
            if (! Schema::hasColumn('asset_components', 'code')) {
                $table->string('code', 20)->nullable()->after('asset_id');
            }
            if (! Schema::hasColumn('asset_components', 'interval_days')) {
                $table->integer('interval_days')->default(90)->after('name');
            }
        });

        Schema::table('log_data', function (Blueprint $table) {
            $table->foreignId('component_id')->nullable()->change();
            if (! Schema::hasColumn('log_data', 'operation_start_at')) {
                $table->dateTime('operation_start_at')->nullable()->after('actual_start_at');
            }
            if (! Schema::hasColumn('log_data', 'operation_end_at')) {
                $table->dateTime('operation_end_at')->nullable()->after('operation_start_at');
            }
            if (! Schema::hasColumn('log_data', 'maintenance_end_at')) {
                $table->dateTime('maintenance_end_at')->nullable()->after('operation_end_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asset_components', function (Blueprint $table) {
            $table->dropColumn(['code', 'interval_days']);
        });
        Schema::table('log_data', function (Blueprint $table) {
            $table->dropColumn(['operation_start_at', 'operation_end_at', 'maintenance_end_at']);
        });
    }
};

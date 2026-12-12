<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('component_id')->constrained('asset_components')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', ['DAMAGE', 'OPERATION', 'MAINTENANCE']);
            $table->date('log_date');
            $table->text('description')->nullable();
            $table->enum('status', ['OPEN', 'CLOSED'])->default('OPEN');
            $table->dateTime('failure_start_at')->nullable();
            $table->dateTime('repair_end_at')->nullable();
            $table->string('failure_mode')->nullable();
            $table->string('failure_cause')->nullable();
            $table->integer('downtime_minutes')->default(0);
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('actual_start_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_data');
    }
};

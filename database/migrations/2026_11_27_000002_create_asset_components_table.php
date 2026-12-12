<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->string('name');
            $table->string('kpi_name')->default('Condition Index');
            $table->enum('ews_status', ['hijau', 'kuning', 'merah'])->default('hijau');
            $table->decimal('ews_value', 8, 2)->default(0);
            $table->string('threshold_green')->default('Normal');
            $table->string('threshold_yellow')->default('Warning');
            $table->string('threshold_red')->default('Critical');
            $table->text('notes')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_components');
    }
};
